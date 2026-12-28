<?php

namespace XoopsModules\Tad_form;

use XoopsModules\Tadtools\AccessibilityFixer;
use XoopsModules\Tadtools\TadFiles;
use XoopsModules\Tadtools\Utility;
use XoopsModules\Tad_form\Tad_form_main;

/**
 * Class Tools
 */
class Tools
{
    public static $int_col = ['csn', 'ofsn', 'sort', 'ssn', 'uid'];

    // 附件工具，tadtools 版本不足時提示升級
    public static function tad_files($subdir = '')
    {
        if (!class_exists(TadFiles::class)) {
            $autoloader = XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php';
            if (is_file($autoloader)) {
                require $autoloader;
            }
        }
        if (!class_exists(TadFiles::class)) {
            xoops_loadLanguage('main', 'tad_form');
            redirect_header(XOOPS_URL . '/', 5, _MD_TAD_FORM_NEED_TADTOOLS);
        }

        return TadFiles::module('tad_form', $subdir, forceDownload: true);
    }

    // 變數過濾
    // $mode：read（輸出）、edit（表單預設值）、write（組進 SQL 字串，會跳脫）、
    // bind（交給預備陳述式參數，處理同 write 但不跳脫，避免存入多餘的反斜線）
    public static function filter($key, $value, $mode = "read", $filter_arr = [])
    {
        global $xoopsDB;
        $myts = \MyTextSanitizer::getInstance();

        if (isset($filter_arr['pass']) && in_array($key, $filter_arr['pass'])) {
            return $value;
        }

        $orig_mode = $mode;
        $is_bind = ($mode == 'bind');
        if ($is_bind) {
            $mode = 'write';
        }
        $escape = function ($v) use ($xoopsDB, $is_bind) {
            return $is_bind ? $v : $xoopsDB->escape($v);
        };

        if ($mode == 'write' && in_array($key, $filter_arr['json'])) {
            $value = json_encode($value, 256);
        }

        if (is_array($value)) {
            foreach ($value as $k => $v) {
                if (isset($filter_arr['json']) and is_array($filter_arr['json']) and in_array($key, $filter_arr['json'])) {
                    $v = self::filter($k, $v, $orig_mode, $filter_arr);
                } else {
                    $v = self::filter($key, $v, $orig_mode, $filter_arr);
                }
                $value[$k] = $v;
            }
        } else {
            if (isset($filter_arr['int']) && in_array($key, $filter_arr['int'], true)) {
                $value = (int) $value;
            } elseif (isset($filter_arr['html']) && in_array($key, $filter_arr['html'], true)) {
                if ($mode == 'edit') {
                    $value = $myts->htmlSpecialChars($value);
                } else {
                    $value = ($mode == 'write') ? $escape(AccessibilityFixer::of(trim((string) $value))) : $myts->displayTarea($value, 1, 1, 1, 1, 0);
                }
            } elseif (isset($filter_arr['text']) && in_array($key, $filter_arr['text'], true)) {
                if ($mode == 'edit') {
                    $value = $myts->htmlSpecialChars($value);
                } else {
                    $value = ($mode == 'write') ? $escape(trim((string) $value)) : $myts->displayTarea($value, 0, 0, 0, 1, 1);
                }
            } elseif (isset($filter_arr['json']) && in_array($key, $filter_arr['json'], true)) {

                if ($mode == 'write') {
                    $value = $escape(trim((string) $value));
                } else {
                    $value = json_decode($value, true);
                    foreach ($value as $k => $v) {
                        $value[$k] = self::filter($k, $v, $mode);
                    }
                }
            } elseif (!isset($filter_arr['pass']) || !in_array($key, $filter_arr['pass'], true)) {
                if ($mode == 'edit') {
                    $value = $myts->htmlSpecialChars($value);
                } else {
                    $value = ($mode == 'write') ? $escape(trim((string) $value)) : $myts->htmlSpecialChars($value);
                }
            }
        }

        return $value;
    }

    // 取得資料庫條件
    public static function get_and_where($where_arr = '', $prefix = '')
    {
        global $xoopsDB;
        if (is_array($where_arr)) {
            $and_where_arr = '';
            foreach ($where_arr as $col => $value) {
                $and_where_arr .= !is_string($col) ? " and {$value}" : " and {$prefix}`{$col}` = '" . $xoopsDB->escape($value) . "'";
            }
        } else {
            $and_where_arr = $where_arr;
        }
        return $and_where_arr;
    }

    // 取得資料庫顯示欄位
    public static function get_view_col($view_cols = [], $prefix = '')
    {
        if (empty($view_cols)) {
            $view_col = $prefix . '*';
        } elseif (is_array($view_cols)) {
            $view_col = $prefix . '`' . implode("`, `{$prefix}", $view_cols) . '`';
        } else {
            $view_col = $view_cols;
        }
        return $view_col;
    }

    // 取得資料庫排序條件
    public static function get_order($order_arr = [], $prefix = '')
    {
        $before_sql   = $order_sql   = $after_sql   = '';
        $before_items = $order_items = $after_items = [];
        if ($order_arr) {
            foreach ($order_arr as $col => $asc) {
                if ($col === 'before order') {
                    $before_items[] = $asc;
                } elseif ($col === 'after order') {
                    $after_items[] = $asc;
                } elseif (!is_string($col) or empty($col)) {
                    $order_items[] = $asc;
                } else {
                    $order_items[] = "{$prefix}`{$col}` $asc";
                }
            }

            $before_sql = empty($before_items) ? '' : implode(',', $before_items);
            $order_sql  = empty($order_items) ? '' : "order by " . implode(',', $order_items);
            $after_sql  = empty($after_items) ? '' : implode(',', $after_items);
        }
        return "$before_sql $order_sql $after_sql";
    }

    // 過濾所有資料
    public static function filter_all_data($filter, $data, $filter_arr)
    {
        if ($filter && \is_array($data)) {
            foreach ($data as $key => $value) {
                $data[$key] = Tools::filter($key, $value, $filter, $filter_arr);
            }
        }
        return $data;
    }

    //取得session
    public static function get_session($force = false)
    {
        global $xoopsUser;

        if ($xoopsUser) {

            //判斷是否對該模組有管理權限
            if (!isset($_SESSION['tad_form_adm']) or $force) {
                $_SESSION['tad_form_adm'] = isset($xoopsUser) && \is_object($xoopsUser) ? $xoopsUser->isAdmin() : false;
            }

            if (!isset($_SESSION['tad_form_manager']) or $force) {
                if (!class_exists(Utility::class)) {
                    $autoloader = XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php';
                    if (is_file($autoloader)) {
                        require $autoloader;
                    }
                }
                $_SESSION['tad_form_manager'] = class_exists(Utility::class)
                    ? Utility::power_chk('tad_form_post', 1, 0, true, 'tad_form')
                    : false;
            }

            //目前登入者（不保留密碼雜湊）
            if (!isset($_SESSION['now_user']) or $force) {
                $_SESSION['now_user'] = ($xoopsUser) ? $xoopsUser->toArray() : [];
            }
            unset($_SESSION['now_user']['pass']);

            if (!isset($_SESSION['all_enable_tad_form']) or $force) {
                $all_tad_form                    = Tad_form_main::get_all(['enable' => '1'], [], [], [], 'ofsn');
                $_SESSION['all_enable_tad_form'] = array_keys($all_tad_form);
                foreach ($all_tad_form as $ofsn => $tad_form) {
                    unset($tad_form['content']);
                    if ($xoopsUser) {
                        if ($tad_form['uid'] == $_SESSION['now_user']['uid']) {
                            $_SESSION['my_form'][$ofsn] = $ofsn;
                        }
                    }
                    // $_SESSION['tad_form'][$ofsn] = $tad_form;
                }
            }
        }
    }

    // 權限檢查
    public static function chk_is_adm($other = '', $id = '', $file = '', $line = '', $mode = '')
    {
        $id   = (int) $id;
        $file = str_replace('\\', '/', $file);

        if (!empty($_SESSION['tad_form_adm'])) {
            return true;
        } elseif ($other == 'my_form' && !empty($id)) {
            // 表單擁有者：先比對 session，再以資料庫的建立者確認
            if (isset($_SESSION['my_form']) && is_array($_SESSION['my_form']) && in_array($id, $_SESSION['my_form'])) {
                return true;
            }
            $now_uid = isset($_SESSION['now_user']['uid']) ? (int) $_SESSION['now_user']['uid'] : 0;
            if ($now_uid > 0 && $now_uid == (int) Tad_form_main::get(['ofsn' => $id], [], 'read', 'uid')) {
                return true;
            }
            if ($mode == 'return') {
                return false;
            }
            redirect_header('index.php', 3, "您對筆資料 ($id) 無操作權限 {$file} ($line)");
        } elseif (($other != '' && !empty($_SESSION[$other])) || strpos($_SERVER['PHP_SELF'], '/admin/') !== false) {
            if (!empty($id) && isset($_SESSION[$other])) {
                if ((is_array($_SESSION[$other]) && in_array($id, $_SESSION[$other])) || $id == $_SESSION[$other]) {
                    return true;
                } elseif ($other == "my_form") {
                    if ($_SESSION['now_user']['uid'] == Tad_form_main::get(['ofsn' => $id], [], 'read', 'uid')) {
                        return true;
                    } else {
                        redirect_header('index.php', 3, "您對筆資料 ($id) 無操作權限 {$file} ($line)");
                    }
                } else {
                    if ($mode == 'return') {
                        return false;
                    } else {
                        redirect_header('index.php', 3, "您對筆資料 ($id) 無操作權限 {$file} ($line)");
                    }
                }
            }
        } else {
            if ($mode == 'return') {
                return false;
            } else {
                redirect_header('index.php', 3, "無操作權限 {$file} ($line)");
            }
        }
    }

    // 附件下載權限：依附件所屬的表單／填報判斷
    public static function can_download($files_sn)
    {
        global $xoopsDB, $xoopsUser;

        $files_sn = (int) $files_sn;
        if ($files_sn <= 0) {
            return false;
        }

        $sql = 'SELECT `col_name`, `col_sn` FROM `' . $xoopsDB->prefix('tad_form_files_center') . '` WHERE `files_sn`=?';
        $result = Utility::query($sql, 'i', [$files_sn]) or Utility::web_error($sql, __FILE__, __LINE__, true);
        $file = $xoopsDB->fetchArray($result);
        if (empty($file)) {
            return false;
        }

        $sn = array_map('intval', explode('-', (string) $file['col_sn']));
        $ofsn = $sn[0] ?? 0;
        if ($ofsn <= 0) {
            return false;
        }
        $sql = 'SELECT COUNT(*) FROM `' . $xoopsDB->prefix('tad_form_main') . '` WHERE `ofsn`=?';
        $result = Utility::query($sql, 'i', [$ofsn]) or Utility::web_error($sql, __FILE__, __LINE__, true);
        list($form_exists) = $xoopsDB->fetchRow($result);
        if (empty($form_exists)) {
            return false;
        }

        // 表單擁有者與站長可下載該表單的所有附件
        if (self::chk_is_adm('my_form', $ofsn, __FILE__, __LINE__, 'return')) {
            return true;
        }

        $form = Tad_form_main::get(['ofsn' => $ofsn], ['can_fill', 'can_view_result']);

        // 表單本身的附件：可填寫或可看結果的群組才能下載
        if ('ofsn' === $file['col_name']) {
            return !empty($form['can_fill']) || (!empty($form['show_result']) && !empty($form['can_view_result']));
        }

        if ('ofsn-csn-ssn' !== $file['col_name'] || count($sn) !== 3) {
            return false;
        }
        list(, $csn, $ssn) = $sn;

        // 填報者本人
        $now_uid = $xoopsUser ? (int) $xoopsUser->uid() : 0;
        if ($now_uid > 0) {
            $sql = 'SELECT `uid` FROM `' . $xoopsDB->prefix('tad_form_fill') . '` WHERE `ssn`=? AND `ofsn`=?';
            $result = Utility::query($sql, 'ii', [$ssn, $ofsn]) or Utility::web_error($sql, __FILE__, __LINE__, true);
            list($fill_uid) = $xoopsDB->fetchRow($result);
            if ((int) $fill_uid === $now_uid) {
                return true;
            }
        }

        // 可看結果的群組：只能下載公開欄位的附件
        if (!empty($form['show_result']) && !empty($form['can_view_result'])) {
            $sql = 'SELECT `public` FROM `' . $xoopsDB->prefix('tad_form_col') . '` WHERE `csn`=? AND `ofsn`=?';
            $result = Utility::query($sql, 'ii', [$csn, $ofsn]) or Utility::web_error($sql, __FILE__, __LINE__, true);
            list($public) = $xoopsDB->fetchRow($result);
            return 1 === (int) $public;
        }

        return false;
    }

    // 刪除附件，回傳刪除的檔案數
    public static function del_files($col_name, $col_sn_arr = [])
    {
        // 呼叫端已完成權限檢查；填報附件可能由其他使用者上傳，故強制刪除
        return self::tad_files()->with(guests: true)->items($col_name, (array) $col_sn_arr)->deleteAll(force: true)->count();
    }

    // 會改變資料的操作：只接受 POST，並驗證 XOOPS Token
    public static function chk_post_token($redirect_to = 'index.php')
    {
        if ('POST' !== \Xmf\Request::getMethod()) {
            redirect_header($redirect_to, 3, _TAD_PERMISSION_DENIED);
        }
        Utility::xoops_security_check(__FILE__, __LINE__, $redirect_to);
    }

    //轉換日期為民國年
    public static function convertDateFormat($inputDate, $show_title = true, $show_week = false)
    {
        $week_arr = ['日', '一', '二', '三', '四', '五', '六'];
        // 将输入的日期字符串拆分为年、月、日
        list($date, $time)        = explode(' ', $inputDate);
        $w                        = date('w', strtotime($date));
        list($year, $month, $day) = explode('-', $date);

        // 将年份转换为民國年
        $rocYear = intval($year);
        if ($rocYear > 1000) {
            $rocYear -= 1911;
        }

        // 返回转换后的日期字符串
        if ($show_title === "full") {
            $title = '中華民國';
        } else {
            $title = $show_title ? '民國' : '';
        }

        $week = $show_week ? "({$week_arr[$w]})" : '';
        return "{$title}{$rocYear}年{$month}月{$day}日{$week}";
    }

    //立即寄出
    public static function send_now($ofsn, $code = '')
    {
        global $xoopsModuleConfig;
        if ($xoopsModuleConfig['can_send_mail']) {
            $xoopsMailer = &getMailer();

            $xoopsMailer->multimailer->ContentType = 'text/html';
            $xoopsMailer->addHeaders('MIME-Version: 1.0');

            $fill = Tad_form_fill::get($ofsn, ['ofsn' => (int) $ofsn, 'code' => (string) $code], ['form', 'ans']);
            if (!is_array($fill) || empty($fill['ssn'])) {
                redirect_header('index.php', 3, "查無填報紀錄");
            }
            if (!hash_equals((string) $fill['code'], (string) $code)) {
                redirect_header('index.php', 3, "驗證碼錯誤");
            }
            $all_ans = "";
            $i       = 1;
            foreach ($fill['ans'] as $csn => $val) {
                // 上傳欄位改成附件連結，其餘填答內容一律跳脫
                if ('upload' === ($fill['form']['col'][$csn]['kind'] ?? '')) {
                    $val = Tad_form_value::mail_files($ofsn, $csn, $fill['ssn']);
                } else {
                    $val = htmlspecialchars((string) $val, ENT_QUOTES, 'UTF-8');
                }
                $all_ans .= "
                <tr>
                    <td bgcolor='#F0F0F0'>{$i}. <b>{$fill['form']['col'][$csn]['title']}</b></td>
                    <td>{$val}</td>
                </tr>";
                $i++;
            }

            $view_result = '';
            if ($fill['form']['can_view_result']) {
                $view_result = "<p><a href='" . XOOPS_URL . "/modules/tad_form/index.php?op=tad_form_fill_index&ofsn={$fill['ofsn']}'>" . _MD_TAD_FORM_VIEW_RESULT . '</a></p>';
            }

            $col_ans = "
            <table border=1>
            <tr><td class='note' colspan=2>{$fill['form']['content']}</td></tr>
            {$all_ans}
            </table>
            {$view_result}
            <p><a href='" . XOOPS_URL . "/modules/tad_form/index.php?op=tad_form_fill_show&ofsn={$fill['ofsn']}&code={$fill['code']}'>" . _MD_TAD_FORM_MY_ANS . "</a></p>
            ";

            $subject = sprintf(_MD_TAD_FORM_MAIL_FORMAT_TITLE, $fill['form']['title'], $fill['man_name'], $fill['fill_time']);
            $content = sprintf(_MD_TAD_FORM_MAIL_CONTENT, $fill['man_name'], $fill['fill_time'], $fill['form']['title'], $col_ans);

            $sHeaders = "MIME-Version: 1.0\r\n" .
                "Content-type: text/html; charset=UTF-8\r\n";

            $email_arr = explode(';', $fill['form']['adm_email']);
            $xoopsMailer->setFromEmail($email_arr[0]);

            if (!empty($fill['email'])) {
                if (!$xoopsMailer->sendMail($fill['email'], $subject, $content, $sHeaders)) {
                    mail($fill['email'], $subject, $content, $sHeaders);
                }
            }

            foreach ($email_arr as $email) {
                if (!empty($email)) {
                    if (!$xoopsMailer->sendMail($email, $subject, $content, $sHeaders)) {
                        mail($email, $subject, $content, $sHeaders);
                    }
                }
            }
        }
    }
}
