<?php
use Xmf\Request;
use XoopsModules\Tad_form\Tad_form_col;

require __DIR__ . '/header.php';
// 關閉除錯訊息
header('HTTP/1.1 200 OK');
$xoopsLogger->activated = false;

// 只接受 POST 並驗證 Token（拖曳排序會重複送出，驗證時不清除 Token）
if ('POST' !== Request::getMethod() || !$GLOBALS['xoopsSecurity']->check(false)) {
    http_response_code(403);
    exit;
}

$updateRecordsArray = Request::getArray('tr', [], 'POST');

$ofsn = Request::getInt('ofsn', 0, 'GET');
$sort = 1;
foreach ($updateRecordsArray as $recordIDValue) {
    // 題目必須屬於該表單（權限由 Tad_form_col::update() 檢查）
    Tad_form_col::update($ofsn, ['csn' => (int) $recordIDValue, 'ofsn' => $ofsn], ['sort' => $sort]);
    $sort++;
}

echo _TAD_SORTED . "(" . date("Y-m-d H:i:s") . ")";
