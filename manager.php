<?php

use Xmf\Request;
use XoopsModules\Tadtools\BootstrapTable;
use XoopsModules\Tadtools\TadUpFiles;
use XoopsModules\Tadtools\Utility;
use XoopsModules\Tad_form\Tad_form_col;
use XoopsModules\Tad_form\Tad_form_fill;
use XoopsModules\Tad_form\Tad_form_main;
use XoopsModules\Tad_form\Tools;

/*-----------引入檔案區--------------*/
require __DIR__ . '/header.php';
// 列表依登入者過濾（個人化內容），停用模組快取
$GLOBALS['xoopsConfig']['module_cache'][$GLOBALS['xoopsModule']->getVar('mid')] = 0;
$xoopsOption['template_main'] = 'tad_form_index.tpl';
require_once XOOPS_ROOT_PATH . '/header.php';

/*-----------執行動作判斷區----------*/
$op = Request::getString('op');
$ofsn = Request::getInt('ofsn');
$csn = Request::getInt('csn');
$files_sn = Request::getInt('files_sn');
$edit_option = Request::getInt('edit_option');
$stop_tad_col_create = Request::getInt('stop_tad_col_create');
$enable = Request::getInt('enable');
$mode = Request::getInt('mode');
$public = Request::getInt('public');
$chk = Request::getInt('chk');
$email_ssn = Request::getArray('email_ssn');
$title = Request::getString('title');
$content = Request::getText('content');
$send_test = Request::getInt('send_test');
$result_col = Request::getArray('result_col');
$admitted = Request::getInt('admitted');
$ssn = Request::getInt('ssn');

if ($ofsn) {
    Tools::chk_is_adm('my_form', $ofsn, __FILE__, __LINE__);
} else {
    Tools::chk_is_adm('tad_form_manager', '', __FILE__, __LINE__);
}

switch ($op) {
    //下載檔案（依附件所屬表單／填報檢查權限，並強制串流下載避免留下公開暫存檔）
    case "tufdl":
        if (!Tools::can_download($files_sn)) {
            redirect_header('index.php', 3, _TAD_PERMISSION_DENIED);
        }
        $TadUpFiles = new TadUpFiles("tad_form");
        $TadUpFiles->add_file_counter($files_sn, false, true);
        exit;

    //預設動作
    case 'tad_form_main_create':
    case 'tad_form_main_form':
        // tad_form_main_form($ofsn);
        Tad_form_main::create($ofsn);
        $op = 'tad_form_main_create';
        break;

    //更新資料
    case 'tad_form_main_store':
        $ofsn = Tad_form_main::store();
        if ('1' == $edit_option) {
            header("location: manager.php?op=tad_form_col_create&ofsn=$ofsn");
            exit;
        }
        header('location: manager.php');
        exit;

    //更新資料
    case 'tad_form_main_update':
        $ofsn = Tad_form_main::update(['ofsn' => $ofsn]);
        if ('1' == $edit_option) {
            header("location: manager.php?op=tad_form_col_create&ofsn=$ofsn");
            exit;
        }
        header('location: manager.php');
        exit;

    //變更狀態資料（僅接受 POST 並驗證 Token）
    case 'tad_form_main_update_enable':
        Tools::chk_post_token('manager.php');
        Tad_form_main::update(['ofsn' => $ofsn], ['enable' => $enable ? 1 : 0]);
        header("location: manager.php");
        exit;

    //複製表單（僅接受 POST 並驗證 Token）
    case 'copy':
        Tools::chk_post_token('manager.php');
        Tad_form_main::copy($ofsn);
        header("location: manager.php");
        exit;

    //刪除資料（僅接受 POST 並驗證 Token）
    case 'tad_form_main_destroy':
        Tools::chk_post_token();
        Tad_form_main::destroy($ofsn, ['ofsn' => $ofsn]);
        header('location: manager.php');
        exit;

    //編輯題目
    case 'tad_form_col_create':
    case 'edit_opt':
        Tad_form_col::create($ofsn, $csn);
        break;

    //編輯所有題目
    case 'tad_form_col_index':
    case 'edit_all_opt':
        Tad_form_col::index($ofsn, ['ofsn' => $ofsn], [], [], ['sort' => 'asc']);
        break;

    //儲存題目
    case 'tad_form_col_store':
        $csn = Tad_form_col::store($ofsn);
        if ('1' == $stop_tad_col_create) {
            Tad_form_main::update(['ofsn' => $ofsn], ['enable' => 1]);
            header("location: manager.php?ofsn={$ofsn}");
            exit;
        }
        header("location: manager.php?op=tad_form_col_create&ofsn={$ofsn}");
        exit;

    //更新題目（題目必須屬於該表單）
    case 'tad_form_col_update':
        Tad_form_col::update($ofsn, ['csn' => $csn, 'ofsn' => $ofsn]);
        header("location: manager.php?op=tad_form_col_index&ofsn=$ofsn");
        exit;

    //更新欄位是否公開（僅接受 POST 並驗證 Token）
    case 'change_public':
        Tools::chk_post_token("manager.php?op=tad_form_col_index&ofsn={$ofsn}");
        Tad_form_col::update($ofsn, ['csn' => $csn, 'ofsn' => $ofsn], ['public' => $public ? 1 : 0]);
        header("location: manager.php?op=tad_form_col_index&ofsn=$ofsn");
        exit;

    //更新欄位是否檢查（僅接受 POST 並驗證 Token）
    case 'change_chk':
        Tools::chk_post_token("manager.php?op=tad_form_col_index&ofsn={$ofsn}");
        Tad_form_col::update($ofsn, ['csn' => $csn, 'ofsn' => $ofsn], ['chk' => $chk ? 1 : 0]);
        header("location: manager.php?op=tad_form_col_index&ofsn=$ofsn");
        exit;

    //刪除題目（僅接受 POST 並驗證 Token）
    case 'tad_form_col_destroy':
        Tools::chk_post_token();
        Tad_form_col::destroy($ofsn, ['csn' => $csn, 'ofsn' => $ofsn]);
        header("location: manager.php?op=tad_form_col_index&ofsn=$ofsn");
        exit;

    //觀看所有結果
    case 'tad_form_fill_index':
        Tad_form_fill::index($ofsn, ['ofsn' => $ofsn], ['ans', 'analysis', 'form'], [], ['fill_time' => 'desc'], 'ssn');
        $BootstrapTable = BootstrapTable::render();
        break;

    //寄信給填報者
    case 'tad_form_fill_mail':
        Tad_form_fill::mail($ofsn);
        break;

    //寄信給填報者
    case 'tad_form_fill_send':
        Tad_form_fill::send($ofsn, $email_ssn, $title, $content, $send_test);
        break;

    //更新結果
    case 'update_result':
        // AJAX：需 POST、有效 Token（重複送出不清除），且填報必須屬於自己的表單
        $GLOBALS['xoopsLogger']->activated = false;
        if ('POST' !== Request::getMethod() || empty($ofsn) || !$GLOBALS['xoopsSecurity']->check(false)) {
            http_response_code(403);
            exit;
        }
        if (Tad_form_fill::update(['ssn' => $ssn, 'ofsn' => $ofsn], ['result_col' => $admitted ? 1 : 0])) {
            echo 'ok';
        }
        exit;

    //預設動作
    default:
        if ($ofsn) {
            $op = 'tad_form_fill_create';
            Tad_form_fill::create($ofsn);
            $op = 'tad_form_fill_create';
            break;
        } else {

            $op = 'tad_form_main_manager';
            $where_arr = [];
            if (!empty($_SESSION['tad_form_adm'])) {
            } elseif (!empty($_SESSION['tad_form_manager'])) {
                $where_arr['uid'] = $_SESSION['now_user']['uid'];
            }
            Tad_form_main::index($where_arr, ['fill_count', 'fill_count', 'col_count', 'sign_group_title', 'view_result_group_title'], [], ['post_date' => 'desc'], 'ofsn', 20);
        }

        break;
}

/*-----------秀出結果區--------------*/
$xoopsTpl->assign('now_op', $op);
$xoopsTpl->assign('toolbar', Utility::toolbar_bootstrap($interface_menu, false, $interface_icon));
$css_ver = @filemtime(__DIR__ . '/css/module.css') ?: 1;
$xoTheme->addStylesheet("modules/tad_form/css/module.css?v={$css_ver}");
require_once XOOPS_ROOT_PATH . '/footer.php';
