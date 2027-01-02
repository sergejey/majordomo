<?php
/** Code audit through the installed gptchat module. Admin only. */
header('Content-Type: application/json; charset=utf-8');
chdir(dirname(__FILE__) . '/../../');
include_once('./config.php');
include_once('./lib/loader.php');
include_once('./load_settings.php');

$session = new session('prj');
include_once(DIR_MODULES . 'control_access/control_access.class.php');
$access = new control_access();

// Same-origin POST only
$selfHost = isset($_SERVER['HTTP_HOST']) ? parse_url('http://' . $_SERVER['HTTP_HOST'], PHP_URL_HOST) : '';
$originHost = isset($_SERVER['HTTP_ORIGIN']) ? parse_url($_SERVER['HTTP_ORIGIN'], PHP_URL_HOST) : '';
$refererHost = isset($_SERVER['HTTP_REFERER']) ? parse_url($_SERVER['HTTP_REFERER'], PHP_URL_HOST) : '';
$sameOrigin = ($originHost === '' || $originHost === $selfHost) && ($refererHost === '' || $refererHost === $selfHost);

// Full admin, or access to a module that embeds the code editor (md comes from the request)
$codeModules = array('scripts', 'objects', 'classes', 'methods', 'patterns', 'commands', 'devices', 'scenes', 'locations', 'layouts', 'pinghosts', 'textfiles', 'telegram');
$md = (string)gr('md');
$isFullAdmin = !empty($session->data['AUTHORIZED']) && isset($session->data['USER_ID']) && (int)$session->data['USER_ID'] === 1;
$allowed = $isFullAdmin || (in_array($md, $codeModules, true) && $access->checkAccess($md));
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$sameOrigin || !$allowed) {
    http_response_code(403);
    echo json_encode(array('status' => 'error', 'msg' => 'Access denied'));
    exit;
}
$file = DIR_MODULES . 'gptchat/gptchat.class.php';
if (!is_file($file)) {
    $msg = defined('LANG_CODEEDITOR_AUDIT_NO_MODULE') ? constant('LANG_CODEEDITOR_AUDIT_NO_MODULE') : 'gptchat module is not installed.';
    echo json_encode(array('status' => 'skip', 'msg' => $msg));
    exit;
}
$code = (string)(isset($_POST['code']) ? $_POST['code'] : '');
$language = strtolower((string)(isset($_POST['language']) ? $_POST['language'] : 'php'));
if (strlen($code) > 200000) {
    echo json_encode(array('status' => 'error', 'msg' => 'Code is too large (200 KB limit).'));
    exit;
}
include_once($file);
$gptchat = new gptchat();
if (!method_exists($gptchat, 'auditCode')) {
    $msg = defined('LANG_CODEEDITOR_AUDIT_NO_METHOD') ? constant('LANG_CODEEDITOR_AUDIT_NO_METHOD') : 'Installed gptchat version does not support code audit.';
    echo json_encode(array('status' => 'skip', 'msg' => $msg));
    exit;
}
try {
    $answer = $gptchat->auditCode($code, $language);
} catch (Throwable $e) {
    echo json_encode(array('status' => 'error', 'msg' => $e->getMessage()));
    exit;
}
if ($answer === '') {
    $msg = defined('LANG_CODEEDITOR_AUDIT_NO_CHAT') ? constant('LANG_CODEEDITOR_AUDIT_NO_CHAT') : 'No audit chat is configured in gptchat.';
    echo json_encode(array('status' => 'skip', 'msg' => $msg));
    exit;
}
echo json_encode(array('status' => 'ok', 'msg' => $answer));