<?php
// 舊版圖片驗證碼（樣板已改用文字算術題，保留此檔供舊頁面相容）
use Xmf\Request;

require __DIR__ . '/header.php';
// 關閉除錯訊息
$xoopsLogger->activated = false;
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
$sn = Request::getInt('ofsn', 0, 'GET');
$num = (string) random_int(100, 999);
$_SESSION['security_code_' . $sn] = $num;

header('HTTP/1.1 200 OK');
header('Content-type: image/png');
$im = imagecreatetruecolor(40, 20);
$text_color = imagecolorallocate($im, 255, 255, 255);
imagestring($im, 5, 5, 2, $num, $text_color);
imagepng($im);
