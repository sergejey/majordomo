<?php
/**
 * Quick code execution for the MajorDoMo code editor.
 * Admin-only. Returns JSON.
 */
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
$codeModules = array('scripts', 'objects', 'classes', 'methods', 'patterns', 'commands', 'devices', 'scenes', 'locations', 'layouts', 'pinghosts', 'textfiles');
$md = (string)gr('md');
$isFullAdmin = !empty($session->data['AUTHORIZED']) && isset($session->data['USER_ID']) && (int)$session->data['USER_ID'] === 1;
$allowed = $isFullAdmin || (in_array($md, $codeModules, true) && $access->checkAccess($md));
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$sameOrigin || !$allowed) {
    http_response_code(403);
    echo json_encode(array('status' => 'error', 'output' => 'Access denied'));
    exit;
}

$type = strtolower((string)(isset($_POST['type']) ? $_POST['type'] : 'php'));
if ($type !== 'php') {
    $msg = defined('LANG_CODEEDITOR_ONLY_PHP') ? constant('LANG_CODEEDITOR_ONLY_PHP') : 'Only PHP code can be executed on the server.';
    echo json_encode(array('status' => 'error', 'output' => $msg));
    exit;
}

$code = (string)(isset($_POST['code']) ? $_POST['code'] : '');
if (strlen($code) > 200000) {
    echo json_encode(array('status' => 'error', 'output' => 'Code is too large (200 KB limit).'));
    exit;
}

@set_time_limit(10);
$startsWithPhpTag = (bool)preg_match('/^\s*<\?(?:php)?/i', $code);
$hasPhpTag = (bool)preg_match('/<\?/', $code);
$code = preg_replace('/^\s*<\?php/i', '', $code);
$code = preg_replace('/^\s*<\?/', '', $code);
$code = preg_replace('/\?>\s*$/', '', $code);
// A leading tag was removed, so the rest is already PHP; prefix ?> only for mixed HTML/PHP code.
$evalCode = ($hasPhpTag && !$startsWithPhpTag) ? '?>' . $code : $code;

$output = '';
$error = '';
set_error_handler(function ($severity, $message, $file, $line) {
    throw new ErrorException($message, 0, $severity, $file, $line);
});
ob_start();
try {
    eval($evalCode);
} catch (Throwable $e) {
    $error = get_class($e) . ': ' . $e->getMessage() . ' (line ' . $e->getLine() . ')';
}
$output = ob_get_clean();
restore_error_handler();

if (strlen($output) > 200000) {
    $output = substr($output, 0, 200000) . "\n... [output truncated]";
}

echo json_encode(array(
    'status' => $error === '' ? 'ok' : 'error',
    'output' => $output,
    'error' => $error,
));