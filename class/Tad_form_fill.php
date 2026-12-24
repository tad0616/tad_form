<?php
namespace XoopsModules\Tad_form;

use XoopsModules\Tadtools\CkEditor;
use XoopsModules\Tadtools\DataList;
use XoopsModules\Tadtools\FormValidator;
use XoopsModules\Tadtools\My97DatePicker;
use XoopsModules\Tadtools\SweetAlert2;
use XoopsModules\Tadtools\TadFiles\TadFilesException;
use XoopsModules\Tadtools\Utility;
use XoopsModules\Tad_form\Tad_form_main;
use XoopsModules\Tad_form\Tad_form_value;
use XoopsModules\Tad_form\Tools;

/**
 * Tad_form module
 *
 * You may not change or alter any portion of this comment or credits
 * of supporting developers from this source code or any supporting source code
 * which is considered copyrighted (c) material of the original comment or credit authors.
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
 *
 * @copyright  The XOOPS Project http://sourceforge.net/projects/xoops/
 * @license    http://www.fsf.org/copyleft/gpl.html GNU public license
 * @package    Tad_form
 * @since      2.5
 * @author     tad
 * @version    $Id $
 **/

class Tad_form_fill
{
    // 過濾用變數的設定
    public static $filter_arr = [
        'int' => ['ssn', 'ofsn', 'uid'], //數字類的欄位
        'html' => [], //含網頁語法的欄位（所見即所得的內容）
        'text' => [], //純大量文字欄位
        'json' => [], //內容為 json 格式的欄位
        'pass' => ['form', 'ans'], //不予過濾的欄位
        'explode' => [], //用分號隔開的欄位
    ];

    //列出所有 Tad_form_fill::index() 資料
    public static function index($ofsn = '', $where_arr = [], $other_arr = [], $view_cols = [], $order_arr = [], $key_name = '', $amount = '')
    {
        global $xoopsTpl;

        if ($amount) {
            if (in_array('analysis', $other_arr)) {
                list($all_tad_form_fill, $analysis, $total, $bar) = self::get_all($where_arr, $other_arr, $view_cols, $order_arr, $key_name, null, 'read', $amount);
                $xoopsTpl->assign('analysis', $analysis);
            } else {
                list($all_tad_form_fill, $total, $bar) = self::get_all($where_arr, $other_arr, $view_cols, $order_arr, $key_name, null, 'read', $amount);
            }
            $xoopsTpl->assign('bar', $bar);
            $xoopsTpl->assign('total', $total);
        } else {
            if (in_array('analysis', $other_arr)) {
                list($all_tad_form_fill, $analysis) = self::get_all($where_arr, $other_arr, $view_cols, $order_arr, $key_name);
                $xoopsTpl->assign('analysis', $analysis);
            } else {
                $all_tad_form_fill = self::get_all($where_arr, $other_arr, $view_cols, $order_arr, $key_name);
            }
        }

        $xoopsTpl->assign('all_tad_form_fill', $all_tad_form_fill);
        $form = Tad_form_main::get(['ofsn' => $ofsn], ['can_view_result', 'col']);
        $xoopsTpl->assign('form', $form);

        // 只有表單擁有者（或站長）可看非公開欄位、填報連結與錄取設定
        $is_form_owner = Tools::chk_is_adm('my_form', $ofsn, __FILE__, __LINE__, 'return');
        $xoopsTpl->assign('is_form_owner', $is_form_owner);
        if ($is_form_owner) {
            $xoopsTpl->assign('result_token', $GLOBALS['xoopsSecurity']->createToken());
        }
    }

    //取得tad_form_fill所有資料陣列
    public static function get_all($where_arr = [], $other_arr = [], $view_cols = [], $order_arr = [], $key_name = false, $get_value = '', $filter = 'read', $amount = '')
    {
        global $xoopsDB;

        $and_sql   = Tools::get_and_where($where_arr);
        $view_col  = Tools::get_view_col($view_cols);
        $order_sql = Tools::get_order($order_arr);
        $order     = $amount ? '' : $order_sql;

        $sql = "SELECT {$view_col} FROM `" . $xoopsDB->prefix("tad_form_fill") . "` WHERE 1 {$and_sql} {$order}";

        // Utility::getPageBar($原sql語法, 每頁顯示幾筆資料, 最多顯示幾個頁數選項);
        if ($amount) {
            $PageBar = Utility::getPageBar($sql, $amount, 10, '', '', $_SESSION['bootstrap'], 'none', $order_sql);
            $bar     = $PageBar['bar'];
            $sql     = $PageBar['sql'];
            $total   = $PageBar['total'];
        }

        $result   = $xoopsDB->query($sql) or Utility::web_error($sql, __FILE__, __LINE__, true);
        $data_arr = $analysis = $col_arr = $form_cache = [];
        $i        = 0;
        if (in_array('analysis', $other_arr) || in_array('all', $other_arr)) {
            $col_arr = Tad_form_col::get_all($where_arr['ofsn'], ['ofsn' => $where_arr['ofsn']], [], [], [], 'csn');
        }
        while ($data = $xoopsDB->fetchArray($result)) {

            $data = Tools::filter_all_data($filter, $data, self::$filter_arr);

            foreach (self::$filter_arr['explode'] as $item) {
                if (strpos($data[$item], '=') !== false) {
                    foreach (explode(';', $data[$item]) as $key => $value) {
                        list($k, $v)              = explode('=', $value);
                        $data[$item . '_arr'][$k] = $v;
                    }
                } else {
                    $data[$item . '_arr'] = explode(';', $data[$item]);
                }
            }

            if (in_array('form', $other_arr) || in_array('all', $other_arr)) {
                $fill_ofsn = (int) $data['ofsn'];
                if (!isset($form_cache[$fill_ofsn])) {
                    $form_cache[$fill_ofsn] = Tad_form_main::get(['ofsn' => $fill_ofsn], ['can_view_result', 'can_fill', 'col']);
                }
                $data['form'] = $form_cache[$fill_ofsn];
            }

            if (in_array('ans', $other_arr) || in_array('analysis', $other_arr) || in_array('all', $other_arr)) {
                $data['ans'] = Tad_form_value::get_all($data['ofsn'], ['ssn' => $data['ssn']], [], [], [], 'csn', 'val');
                if (in_array('analysis', $other_arr) || in_array('all', $other_arr)) {
                    foreach ($col_arr as $csn => $col) {
                        if ($col['func'] == "sum") {
                            $analysis[$csn]['sum'] = ($analysis[$csn]['sum'] ?? 0) + (int) ($data['ans'][$csn] ?? 0);
                        } elseif ($col['func'] == "avg") {
                            $analysis[$csn]['sum'] = ($analysis[$csn]['sum'] ?? 0) + (int) ($data['ans'][$csn] ?? 0);
                            $analysis[$csn]['count'] = ($analysis[$csn]['count'] ?? 0) + 1;
                        } elseif ($col['func'] == "count") {
                            $val_arr = explode(';', (string) ($data['ans'][$csn] ?? ''));
                            foreach ($val_arr as $value) {
                                $analysis[$csn]['count'][$value] = ($analysis[$csn]['count'][$value] ?? 0) + 1;
                            }
                        }
                    }
                }
            }

            if (in_array('email_id', $other_arr) || in_array('all', $other_arr)) {
                list($data['email'], $mail) = explode('@', $data['email']);
            }

            $new_key            = $key_name ? $data[$key_name] : $i;
            $data_arr[$new_key] = $get_value ? $data[$get_value] : $data;
            $i++;
        }

        if (in_array('analysis', $other_arr) || in_array('all', $other_arr)) {
            foreach ($col_arr as $csn => $col) {
                $analysis[$csn]['title'] = $col['title'];
                $analysis[$csn]['func']  = $col['func'];
                if ($col['func'] == "avg") {
                    // 沒有填報資料時避免除以零
                    $analysis[$csn]['val'] = empty($analysis[$csn]['count']) ? 0 : $analysis[$csn]['sum'] / $analysis[$csn]['count'];
                } elseif ($col['func'] == "sum") {
                    $analysis[$csn]['val'] = $analysis[$csn]['sum'] ?? 0;
                } elseif ($col['func'] == "count") {
                    $analysis[$csn]['val'] = $analysis[$csn]['count'] ?? [];
                }
            }

            if ($amount) {
                return [$data_arr, $analysis, $total, $bar];
            } else {
                return [$data_arr, $analysis];
            }
        } else {
            if ($amount) {
                return [$data_arr, $total, $bar];
            } else {
                return $data_arr;
            }

        }

    }

    //以流水號秀出某筆 Tad_form_fill::show() 資料內容
    public static function show($ofsn, $where_arr = [], $other_arr = [], $mode = '')
    {
        global $xoopsTpl;

        if (empty($where_arr)) {
            redirect_header('index.php', 3, _MD_TAD_FORM_NO_CONDITIONS . __FILE__ . __LINE__);
        }

        $all = self::get($ofsn, $where_arr, $other_arr);

        if (empty($all)) {
            return false;
        }

        foreach ($all as $key => $value) {
            $value     = Tools::filter($key, $value, 'read', self::$filter_arr);
            $all[$key] = $value;
            $$key      = $value;
        }

        $history_fill = [];
        if (!empty($_SESSION['now_user']['uid']) && !empty($form['multi_sign'])) {
            $history_fill = self::get_all(['ofsn' => $ofsn, 'uid' => $_SESSION['now_user']['uid']], [], [], ['fill_time' => 'desc']);
            self::render_destroy_js($ofsn);
        }
        $xoopsTpl->assign('history_fill', $history_fill);
        $xoopsTpl->assign('is_form_owner', Tools::chk_is_adm('my_form', $ofsn, __FILE__, __LINE__, 'return'));

        if ($mode == "return") {
            return $all;
        } elseif ($mode == "assign_all") {
            $xoopsTpl->assign('tad_form_fill', $all);
        } else {
            foreach ($all as $key => $value) {
                $xoopsTpl->assign($key, $value);
            }
        }
    }

    // 刪除填報的確認 JS（以 POST 送出並帶 XOOPS Token）
    private static function render_destroy_js($ofsn)
    {
        $ofsn  = (int) $ofsn;
        $token = $GLOBALS['xoopsSecurity']->createToken();
        $SweetAlert2 = new SweetAlert2();
        $SweetAlert2->setVar('method', 'post');
        $SweetAlert2->render('tad_form_fill_destroy_func', XOOPS_URL . "/modules/tad_form/index.php?op=tad_form_fill_destroy&ofsn={$ofsn}&XOOPS_TOKEN_REQUEST={$token}&ssn=", 'ssn');
    }

    // 判斷目前使用者是否可以操作某筆填報（站長、表單擁有者、填報本人或持有驗證碼的訪客）
    public static function can_edit_fill($ofsn, $fill, $code = '')
    {
        if (!is_array($fill) || empty($fill['ssn']) || (int) $fill['ofsn'] !== (int) $ofsn) {
            return false;
        }
        if (Tools::chk_is_adm('my_form', $ofsn, __FILE__, __LINE__, 'return')) {
            return true;
        }
        $uid = isset($_SESSION['now_user']['uid']) ? (int) $_SESSION['now_user']['uid'] : 0;
        if ($uid > 0) {
            return (int) $fill['uid'] === $uid;
        }
        return '' !== (string) $code && hash_equals((string) $fill['code'], (string) $code);
    }

    //以流水號取得某筆 tad_form_fill 資料
    public static function get($ofsn, $where_arr = [], $other_arr = [], $filter = 'read', $only_key = '')
    {
        global $xoopsDB;

        if (empty($where_arr)) {
            redirect_header('index.php', 3, _MD_TAD_FORM_NO_CONDITIONS . __FILE__ . __LINE__);
        }

        $and_sql = Tools::get_and_where($where_arr);

        $sql    = "SELECT * FROM `" . $xoopsDB->prefix("tad_form_fill") . "` WHERE 1 $and_sql";
        $result = $xoopsDB->query($sql) or Utility::web_error($sql, __FILE__, __LINE__, true);
        $data   = $xoopsDB->fetchArray($result);
        $data   = Tools::filter_all_data($filter, $data, self::$filter_arr);

        if (in_array('form', $other_arr) || in_array('all', $other_arr)) {
            $data['form'] = Tad_form_main::get(['ofsn' => $ofsn], ['can_view_result', 'can_fill', 'col', 'ssn' => $data['ssn']]);
        }

        if (in_array('ans', $other_arr) || in_array('all', $other_arr)) {
            $data['ans'] = Tad_form_value::get_all($ofsn, ['ssn' => $data['ssn']], [], [], [], 'csn', 'val');
        }

        foreach (self::$filter_arr['explode'] as $item) {
            if (strpos($data[$item], '=') !== false) {
                foreach (explode(';', $data[$item]) as $key => $value) {
                    list($k, $v)              = explode('=', $value);
                    $data[$item . '_arr'][$k] = $v;
                }
            } else {
                $data[$item . '_arr'] = explode(';', $data[$item]);
            }
        }

        if ($only_key) {
            return $data[$only_key];
        } else {
            return $data;
        }
    }

    //tad_form_fill 編輯表單
    public static function create($ofsn = '', $ssn = '', $code = '', $mode = '')
    {
        global $xoopsTpl;

        $ofsn = (int) $ofsn;
        $ssn  = (int) $ssn;
        $code = (string) $code;
        $uid  = isset($_SESSION['now_user']['uid']) ? (int) $_SESSION['now_user']['uid'] : 0;

        // 只能載入自己有權限的填報（避免帶入他人的 ssn 預填他人答案）
        if ($ssn && !self::can_edit_fill($ofsn, self::get($ofsn, ['ofsn' => $ofsn, 'ssn' => $ssn]), $code)) {
            $ssn = 0;
        }

        $form_other = ['can_fill', 'col'];
        if ($ssn) {
            $form_other['ssn'] = $ssn;
            // } elseif ($tad_form_fill['ssn']) {
            //     $form_other['ssn'] = $tad_form_fill['ssn'];
            // }
        }

        $where_arr_main['ofsn'] = $ofsn;
        if (empty($_SESSION['tad_form_adm']) && empty($_SESSION['tad_form_manager'])) {
            $where_arr_main['enable'] = 1;
        }
        $form = Tad_form_main::get($where_arr_main, $form_other);

        if (!empty($ssn) && $uid) {
            $tad_form_fill = self::get($ofsn, ['ofsn' => $ofsn, 'ssn' => $ssn]);
        } elseif (!empty($code)) {
            $tad_form_fill = self::get($ofsn, ['ofsn' => $ofsn, 'code' => $code]);
        } elseif (!empty($ofsn) && $uid && empty($form['multi_sign'])) {
            $tad_form_fill = self::get($ofsn, ['ofsn' => $ofsn, 'uid' => $uid]);
        } else {
            $tad_form_fill = [];
        }
        if (!is_array($tad_form_fill)) {
            $tad_form_fill = [];
        }

        $xoopsTpl->assign('form', $form);
        $xoopsTpl->assign('is_form_owner', Tools::chk_is_adm('my_form', $ofsn, __FILE__, __LINE__, 'return'));

        if (empty($form['can_fill'])) {
            if ($mode == 'return') {
                return sprintf(_MD_TAD_FORM_CANT_SIGN, $form['title']);
            } else {
                redirect_header($_SERVER['PHP_SELF'], 3, sprintf(_MD_TAD_FORM_CANT_SIGN, $form['title']));
            }

        }

        //預設值設定
        $def['ofsn'] = $ofsn;

        if (empty($tad_form_fill)) {
            $tad_form_fill = $def;
        }
        foreach ($tad_form_fill as $key => $value) {
            $value = Tools::filter($key, $value, 'edit', self::$filter_arr);
            $$key  = isset($tad_form_fill[$key]) ? $tad_form_fill[$key] : $def[$key];
            $xoopsTpl->assign($key, $value);
        }

        $op = (!empty($ofsn)) ? "tad_form_fill_update" : "tad_form_fill_store";
        $xoopsTpl->assign('next_op', $op);

        //套用formValidator驗證機制
        $formValidator = new FormValidator("#myForm", true);
        $formValidator->render();

        DataList::render();
        My97DatePicker::render();

        //加入Token安全機制
        Utility::token_form();

        // 驗證碼改用文字算術題（螢幕閱讀器可讀，符合 WCAG 1.1.1）；答案存在 session，由 save() 比對
        if (!empty($form['captcha'])) {
            // 同一次請求中（例如頁面與區塊同時顯示同一張表單）沿用同一題，避免答案被覆蓋
            static $captcha_question = [];
            if (!isset($captcha_question[$ofsn])) {
                // 區塊可能出現在其他模組頁面，先確保語言常數已載入
                if (!defined('_MD_TAD_FORM_CAPTCHA_QUESTION')) {
                    xoops_loadLanguage('main', 'tad_form');
                }
                $num1 = random_int(1, 20);
                $num2 = random_int(1, 20);
                $_SESSION['security_code_' . $ofsn] = (string) ($num1 + $num2);
                $captcha_question[$ofsn] = sprintf(_MD_TAD_FORM_CAPTCHA_QUESTION, $num1, $num2);
            }
            $xoopsTpl->assign('captcha_question', $captcha_question[$ofsn]);
        }

        $history_fill = [];
        if ($uid && !empty($form['multi_sign'])) {
            $history_fill = self::get_all(['ofsn' => $ofsn, 'uid' => $uid], [], [], ['fill_time' => 'desc']);
            //刪除確認的JS
            self::render_destroy_js($ofsn);
        }
        $xoopsTpl->assign('history_fill', $history_fill);
        // 姓名與 Email 交給樣板跳脫，這裡給原始值：
        // 編輯既有填報時沿用填報內的資料，新填報才以登入者資料預填
        if (!empty($tad_form_fill['ssn'])) {
            $raw_fill = self::get($ofsn, ['ofsn' => $ofsn, 'ssn' => (int) $tad_form_fill['ssn']], [], false);
            $xoopsTpl->assign('man_name', (string) ($raw_fill['man_name'] ?? ''));
            $xoopsTpl->assign('email', (string) ($raw_fill['email'] ?? ''));
        } else {
            $xoopsTpl->assign('man_name', (string) ($_SESSION['now_user']['name'] ?? ''));
            $xoopsTpl->assign('email', (string) ($_SESSION['now_user']['email'] ?? ''));
        }

    }

    //儲存資料到 Tad_form_fill::save() 中
    public static function save($ofsn, $ssn = '', $data_arr = [])
    {
        global $xoopsDB;
        //XOOPS表單安全檢查
        if (empty($data_arr)) {
            Utility::xoops_security_check(__FILE__, __LINE__);

            $data_arr = $_POST;
        }

        $ofsn = (int) $ofsn;
        $ssn  = (int) $ssn;
        $uid  = isset($_SESSION['now_user']['uid']) ? (int) $_SESSION['now_user']['uid'] : 0;
        $now  = date('Y-m-d H:i:s', xoops_getUserTimestamp(time()));

        $form     = Tad_form_main::get(['ofsn' => $ofsn], ['can_fill']);
        $is_owner = Tools::chk_is_adm('my_form', $ofsn, __FILE__, __LINE__, 'return');

        // 伺服器端檢查是否可填寫：表單存在、群組可填，且（非擁有者時）已啟用並在填寫期間內
        $form_closed = empty($form['enable']) || (string) $form['start_date'] > $now || (string) $form['end_date'] < $now;
        if (empty($form['ofsn']) || empty($form['can_fill']) || (!$is_owner && $form_closed)) {
            redirect_header('index.php', 3, sprintf(_MD_TAD_FORM_CANT_SIGN, $form['title'] ?? ''));
        }

        if ('1' == $form['captcha']) {
            $captcha = isset($data_arr['security_images_' . $ofsn]) && is_scalar($data_arr['security_images_' . $ofsn]) ? trim((string) $data_arr['security_images_' . $ofsn]) : '';
            $answer  = isset($_SESSION['security_code_' . $ofsn]) ? (string) $_SESSION['security_code_' . $ofsn] : '';
            // 每題只能作答一次，答錯也作廢，避免反覆猜測
            unset($_SESSION['security_code_' . $ofsn]);
            if ('' === $captcha || '' === $answer || !hash_equals($answer, $captcha)) {
                redirect_header("index.php?op=tad_form_fill_create&ofsn=$ofsn", 3, _MD_TAD_FORM_CAPTCHA_ERROR);
            }
        }

        // 只取用表單需要的欄位，不以 $$key 方式把 POST 展開成區域變數
        // man_name、email 交由 update()／store() 依 $filter_arr 過濾
        $man_name = isset($data_arr['man_name']) && is_scalar($data_arr['man_name']) ? trim((string) $data_arr['man_name']) : '';
        $email    = isset($data_arr['email']) && is_scalar($data_arr['email']) ? trim((string) $data_arr['email']) : '';
        $in_code  = isset($data_arr['code']) && is_scalar($data_arr['code']) ? (string) $data_arr['code'] : '';
        $ans      = isset($data_arr['ans']) && is_array($data_arr['ans']) ? $data_arr['ans'] : [];
        $need_csn = isset($data_arr['need_csn']) && is_array($data_arr['need_csn']) ? $data_arr['need_csn'] : [];

        if ($ssn && $is_owner && self::can_edit_fill($ofsn, self::get($ofsn, ['ofsn' => $ofsn, 'ssn' => $ssn]), $in_code)) {
            // 表單擁有者（或站長）編輯指定的填報：存回該筆，不可改存到擁有者自己的填報
        } elseif ($form['multi_sign'] != 1 && $uid > 0) {
            // 不允許多次填寫時，登入者一律以自己的填報為準（不然會重複填）
            $ssn = (int) self::get($ofsn, ['ofsn' => $ofsn, 'uid' => $uid], [], 'read', 'ssn');
        } elseif ($ssn && !self::can_edit_fill($ofsn, self::get($ofsn, ['ofsn' => $ofsn, 'ssn' => $ssn]), $in_code)) {
            // 帶入的 ssn 不屬於目前使用者，拒絕覆寫他人的填報
            redirect_header("index.php?op=tad_form_fill_create&ofsn=$ofsn", 3, _TAD_PERMISSION_DENIED);
        }

        if ($ssn) {
            // 更新時保留原填報者 uid，避免表單擁有者編輯後變成擁有者的填報
            self::update(['ssn' => $ssn, 'ofsn' => $ofsn], ['man_name' => $man_name, 'email' => $email, 'fill_time' => $now]);
        } else {
            $code = md5("{$ofsn}{$uid}{$man_name}{$email}{$now}" . bin2hex(random_bytes(8)));
            $ssn  = (int) self::store(['ofsn' => $ofsn, 'uid' => $uid, 'man_name' => $man_name, 'email' => $email, 'fill_time' => $now, 'code' => $code], ($form['multi_sign'] != 1) ? 'INSERT' : 'REPLACE');
        }

        // 只接受屬於本表單的題目
        $col_kind = [];
        $sql      = 'SELECT `csn`, `kind` FROM `' . $xoopsDB->prefix('tad_form_col') . '` WHERE `ofsn`=?';
        $result   = Utility::query($sql, 'i', [$ofsn]) or Utility::web_error($sql, __FILE__, __LINE__, true);
        while (list($col_csn, $col_kind_name) = $xoopsDB->fetchRow($result)) {
            $col_kind[(int) $col_csn] = $col_kind_name;
        }

        //再存填寫資料
        $data_arr = $upload_errors = [];
        foreach ($ans as $csn => $val) {
            $csn = (int) $csn;
            if (!isset($col_kind[$csn]) || isset($data_arr[$csn])) {
                continue;
            }
            if ('upload' === $col_kind[$csn]) {
                // 檔案不合格時先存完其他答案，最後再提示
                try {
                    Tad_form_value::files($ofsn, $csn, $ssn)->saveForm("upload{$csn}", maxWidth: 1980, thumbWidth: 480, description: '');
                } catch (TadFilesException $e) {
                    $upload_errors[] = htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
                }
                $value = "upload{$csn}";
            } elseif (is_array($val)) {
                $value = implode(';', array_map('strval', array_filter($val, 'is_scalar')));
            } else {
                $value = is_scalar($val) ? (string) $val : '';
            }

            $value = $xoopsDB->escape($value);

            $data_arr[$csn] = "('{$ssn}', '{$csn}', '{$value}')";
        }

        Tad_form_value::store($data_arr, 'REPLACE', true);

        //把一些沒填的欄位也補上空值
        $data_arr2 = [];
        foreach ($need_csn as $csn) {
            $csn = is_scalar($csn) ? (int) $csn : 0;
            if (!isset($col_kind[$csn]) || isset($data_arr[$csn])) {
                continue;
            }
            $data_arr2[$csn] = "('{$ssn}', '{$csn}', '')";
        }
        Tad_form_value::store($data_arr2, 'REPLACE', true);

        $code = self::get($ofsn, ['ofsn' => $ofsn, 'ssn' => $ssn], [], 'read', 'code');

        if (!empty($upload_errors)) {
            redirect_header("index.php?op=tad_form_fill_create&ofsn={$ofsn}&ssn={$ssn}&code={$code}", 5, implode('<br>', $upload_errors));
        }

        return [$ssn, $code];
    }

    //新增資料到 tad_form_fill 中
    public static function store($data_arr = [], $insert = "INSERT")
    {
        global $xoopsDB;

        //XOOPS表單安全檢查
        if (empty($data_arr)) {
            Utility::xoops_security_check(__FILE__, __LINE__);

            $data_arr = $_POST;
        }

        foreach ($data_arr as $key => $value) {
            $$key = Tools::filter($key, $value, 'bind', self::$filter_arr);
        }

        $now = date('Y-m-d H:i:s', xoops_getUserTimestamp(time()));

        $sql = $insert . ' INTO `' . $xoopsDB->prefix('tad_form_fill') . '` (
            `ofsn`, `uid`, `man_name`, `email`, `fill_time`,  `code`
        ) VALUES(?, ?, ?, ?, ?, ?)';
        Utility::query($sql, 'iissss', [(int) $ofsn, (int) $_SESSION['now_user']['uid'], (string) $man_name, (string) $email, (string) $now, (string) $code]);

        //取得最後新增資料的流水編號
        $ssn = $xoopsDB->getInsertId();
        return $ssn;
    }

    //更新tad_form_fill某一筆資料
    public static function update($where_arr = [], $data_arr = [])
    {
        global $xoopsDB;

        // 只允許程式內指定的欄位與條件（原本未被呼叫且語法錯誤的 POST 分支已移除）
        $allow_cols = ['uid', 'man_name', 'email', 'fill_time', 'result_col'];
        if (empty($where_arr) || empty($data_arr)) {
            return false;
        }

        $and = Tools::get_and_where($where_arr);

        $col_arr = [];
        foreach ($data_arr as $key => $value) {
            if (!in_array($key, $allow_cols, true)) {
                continue;
            }
            $value     = Tools::filter($key, $value, 'write', self::$filter_arr);
            $col_arr[] = "`$key` = '{$value}'";
        }
        if (empty($col_arr)) {
            return false;
        }
        $update_cols = implode(', ', $col_arr);
        $sql         = "UPDATE `" . $xoopsDB->prefix("tad_form_fill") . "` SET
            $update_cols WHERE 1 $and";

        $xoopsDB->queryF($sql) or Utility::web_error($sql, __FILE__, __LINE__, true);

        return true;
    }

    //刪除 Tad_form_fill::destroy()某筆資料資料
    public static function destroy($ofsn = '', $where_arr = [])
    {
        global $xoopsDB;

        if (empty($where_arr)) {
            return;
        }

        $destroy_item_arr = self::get_all($where_arr);

        $and = Tools::get_and_where($where_arr);

        $sql = "DELETE FROM `" . $xoopsDB->prefix("tad_form_fill") . "`
        WHERE 1 $and";
        $xoopsDB->queryF($sql) or Utility::web_error($sql, __FILE__, __LINE__, true);

        foreach ($destroy_item_arr as $destroy_item) {
            Tad_form_value::destroy($destroy_item['ofsn'], ['ssn' => $destroy_item['ssn']]);
        }
    }

    //寄信 Tad_form_fill::mail() 界面
    public static function mail($ofsn = '')
    {
        global $xoopsTpl;
        $form = Tad_form_main::get(['ofsn' => $ofsn], ['col', 'all_apply']);
        $xoopsTpl->assign('form', $form);

        $CkEditor = new CkEditor('tad_form', 'content', '');
        $CkEditor->setHeight(350);
        $editor = $CkEditor->render();
        $xoopsTpl->assign('editor', $editor);

        //加入Token安全機制
        Utility::token_form();
    }

    // Tad_form_fill::send() 寄發信件
    public static function send($ofsn = '', $email_ssn = [], $title = '', $content = '', $send_test = 0)
    {

        global $xoopsTpl;
        //XOOPS表單安全檢查
        Utility::xoops_security_check(__FILE__, __LINE__);
        Utility::token_form();

        $email_ssn                             = is_array($email_ssn) ? $email_ssn : [];
        $xoopsMailer                           = getMailer();
        $xoopsMailer->multimailer->ContentType = 'text/html';
        $xoopsMailer->addHeaders('MIME-Version: 1.0');

        $form = Tad_form_main::get(['ofsn' => $ofsn], ['col', 'all_apply']);
        $xoopsTpl->assign('form', $form);

        $CkEditor = new CkEditor('tad_form', 'content', $content);
        $CkEditor->setHeight(350);
        $editor = $CkEditor->render();
        $xoopsTpl->assign('editor', $editor);

        $email_arr = explode(';', $form['adm_email']);
        $xoopsMailer->setFromEmail($email_arr[0]);

        $i            = 0;
        $mail_test    = [];
        $mail_rersult = '';
        // Utility::dd($form);
        foreach ($email_ssn as $ssn => $mail) {
            // 只寄給本表單的填報者
            if (!isset($form['all_apply'][$ssn])) {
                continue;
            }
            $new_content = str_replace('{name}', $form['all_apply'][$ssn]['man_name'], $content);
            foreach ($form['col'] as $csn => $col) {
                // 填答內容放進 HTML 信件前先跳脫，上傳欄位改成附件連結
                if ('upload' === $col['kind']) {
                    $col_ans = Tad_form_value::mail_files($ofsn, $csn, $ssn);
                } else {
                    $col_ans = htmlspecialchars((string) ($form['all_apply'][$ssn]['ans'][$csn] ?? ''), ENT_QUOTES, 'UTF-8');
                }
                $new_content = str_replace("{{$col['title']}}", $col_ans, $new_content);
            }

            if ($send_test) {
                $mail_test[$i]['mail']    = $mail;
                $mail_test[$i]['title']   = $title;
                $mail_test[$i]['content'] = $new_content;
                $i++;
            } else {
                if ($xoopsMailer->sendMail($mail, $title, $new_content, [])) {
                    $mail_rersult .= "{$mail} " . _MD_TAD_FORM_SEND_OK . '<br>';
                } else {
                    $mail_rersult .= "{$mail} " . _MD_TAD_FORM_SEND_ERROR . '<br>';
                }
            }
        }

        if ($send_test) {
            $xoopsTpl->assign('mail_test', $mail_test);
        } else {
            redirect_header($_SERVER['PHP_SELF'], 3, $mail_rersult);
        }

    }
}
