<?php

$strict_mask = PHP_VERSION_ID < 80400 ? E_STRICT : 0;
error_reporting(E_ALL & ~($strict_mask | E_NOTICE | E_DEPRECATED));
mb_internal_encoding("UTF-8");


$settings = SQLSelect('SELECT NAME, VALUE FROM settings');
$total = count($settings);

if (isset($_GET['theme']) && !defined('SETTINGS_THEME')) {
    Define('SETTINGS_THEME', $_GET['theme']);
}

// user theme switch (home pages): a cookie overrides the saved theme
if (!defined('SETTINGS_THEME') && isset($_COOKIE['user_theme']) && in_array($_COOKIE['user_theme'], array('dark', 'light', 'auto'), true)) {
    Define('SETTINGS_THEME', $_COOKIE['user_theme']);
}

if (isset($_GET['disable_websockets'])) {
    Define('DISABLE_WEBSOCKETS', 1);
}

if (isset($_GET['lang'])) {
    Define("SETTINGS_SITE_LANGUAGE", ($_GET['lang'] === 'ua' ? 'uk' : $_GET['lang']));
    $_SESSION['lang'] = SETTINGS_SITE_LANGUAGE;
} elseif (isset($_SESSION['lang'])) {
    Define("SETTINGS_SITE_LANGUAGE", ($_SESSION['lang'] === 'ua' ? 'uk' : $_SESSION['lang']));
}


for ($i = 0; $i < $total; $i++) {
    if ($settings[$i]['NAME'] == 'SITE_TIMEZONE' && !in_array($settings[$i]['VALUE'], DateTimeZone::listIdentifiers())) {
        continue;
    }
    if ($settings[$i]['NAME'] == 'SITE_LANGUAGE') {
        $normalized = ($settings[$i]['VALUE'] === 'ua' ? 'uk' : $settings[$i]['VALUE']);
        if ($normalized !== $settings[$i]['VALUE']) {
            SQLExec("UPDATE settings SET VALUE='uk' WHERE NAME='SITE_LANGUAGE'");
            $settings[$i]['VALUE'] = $normalized;
            $_SESSION['lang'] = $normalized;
        }
    }
    if (!defined('SETTINGS_' . $settings[$i]['NAME'])) {
        Define('SETTINGS_' . $settings[$i]['NAME'], $settings[$i]['VALUE']);
    }
}


// Control panel pages, including its update consoles: they use the panel theme and the admin Bootstrap.
// admin.php defines MJ_PANEL itself, so /panel/*.html served by nf.php counts too.
$mj_is_panel = defined('MJ_PANEL') ? (bool) MJ_PANEL : (isset($_SERVER['SCRIPT_NAME']) && preg_match('#/(admin|print_all|modules/(market|saverestore)/update_iframe)\.php$#', $_SERVER['SCRIPT_NAME']));
if (!defined('MJ_PANEL')) {
    Define('MJ_PANEL', $mj_is_panel ? 1 : 0);
}

if (!defined('SETTINGS_SITE_TIMEZONE')) {
    Define('SETTINGS_SITE_TIMEZONE', 'Europe/Minsk');
}

ini_set('date.timezone', SETTINGS_SITE_TIMEZONE);
date_default_timezone_set(SETTINGS_SITE_TIMEZONE);

// What `auto` means right now; the panel switch uses it without a page reload.
if (!defined('MJ_THEME_AUTO')) {
    $mj_hour = (int) date('H');
    Define('MJ_THEME_AUTO', ($mj_hour >= 7 && $mj_hour < 19) ? 'light' : 'dark');
}

// Effective colour theme for templates. The saved SETTINGS_THEME is the source
// of truth; a cookie is respected only after an explicit manual switch in the
// admin UI (theme_manual=1). This prevents a stale `theme` cookie from
// overriding a theme that was just changed in settings. `auto` is resolved by
// server time (07:00-19:00 = light).
if (!defined('MJ_THEME')) {
    // User theme comes from settings only; the control panel may have its own
    // theme in the `panel_theme` cookie and must not affect the user theme.
    $mj_theme_value = defined('SETTINGS_THEME') ? SETTINGS_THEME : 'light';
    $mj_panel_theme = '';
    // A page in a frame follows the page that embeds it: home or control panel.
    $mj_panel_owner = $mj_is_panel;
    if (isset($_SERVER['HTTP_SEC_FETCH_DEST'], $_SERVER['HTTP_SEC_FETCH_SITE'], $_SERVER['HTTP_REFERER'])
        && $_SERVER['HTTP_SEC_FETCH_DEST'] === 'iframe' && $_SERVER['HTTP_SEC_FETCH_SITE'] === 'same-origin') {
        $mj_referer_path = (string) parse_url($_SERVER['HTTP_REFERER'], PHP_URL_PATH);
        $mj_panel_owner = strpos($mj_referer_path, ROOTHTML . 'admin.php') === 0 || strpos($mj_referer_path, ROOTHTML . 'panel/') === 0;
    }
    if ($mj_panel_owner) {
        if (!empty($_COOKIE['panel_theme'])) {
            $mj_panel_theme = $_COOKIE['panel_theme'];
        } elseif (!empty($_COOKIE['theme_manual']) && !empty($_COOKIE['theme'])) {
            // cookie made by older versions from the panel switch
            $mj_panel_theme = $_COOKIE['theme'];
        }
        if (in_array($mj_panel_theme, array('dark', 'light', 'auto'), true)) {
            $mj_theme_value = $mj_panel_theme;
        }
    }
    if ($mj_theme_value === 'auto') {
        $mj_theme_value = MJ_THEME_AUTO;
    }
    if (!in_array($mj_theme_value, array('dark', 'light'), true)) {
        $mj_theme_value = 'light';
    }
    Define('MJ_THEME', $mj_theme_value);
}

if (!defined('SETTINGS_SITE_LANGUAGE')) {
    Define('SETTINGS_SITE_LANGUAGE', 'en');
}

if (!defined('GIT_URL')) {
    Define('GIT_URL', 'https://github.com/sergejey/majordomo/');
}
if (!isset($aditional_git_urls)) {
    $aditional_git_urls = array();
}

// language selection by settings
if (SETTINGS_SITE_LANGUAGE && file_exists(ROOT . 'languages/' . SETTINGS_SITE_LANGUAGE . '.php')) {
    include_once(ROOT . 'languages/' . SETTINGS_SITE_LANGUAGE . '.php');
}
include_once(ROOT . 'languages/default.php');

if (LANG_SETTINGS_SITE_LANGUAGE_CODE) {
    Define('SETTINGS_SITE_LANGUAGE_CODE', LANG_SETTINGS_SITE_LANGUAGE_CODE);
} elseif (SETTINGS_SITE_LANGUAGE == 'en') {
    Define('SETTINGS_SITE_LANGUAGE_CODE', 'en_GB');
} else {
    Define('SETTINGS_SITE_LANGUAGE_CODE', '');
}

// New Year decoration window: 25 December - 15 January (site timezone).
if (!defined('MJ_HOLIDAY_SEASON')) {
    $mj_holiday_day = (int)date('nd');
    Define('MJ_HOLIDAY_SEASON', (($mj_holiday_day >= 1225) || ($mj_holiday_day <= 115)) ? 1 : 0);
}

function timezone_offset_string($offset)
{
    return sprintf("%s%02d:%02d", ($offset >= 0) ? '+' : '-', abs(intdiv($offset, 3600)), abs(intdiv($offset % 3600, 60)));
}

$offset = timezone_offset_get(new DateTimeZone(SETTINGS_SITE_TIMEZONE), new DateTime());
$offset_text = timezone_offset_string($offset);
SQLExec("SET time_zone = '" . $offset_text . "';");


if (isset($_SERVER['REQUEST_METHOD']) &&
    ($_SERVER['REQUEST_METHOD'] == 'GET' || $_SERVER['REQUEST_METHOD'] == 'POST') &&
    defined('WAIT_FOR_MAIN_CYCLE') &&
    WAIT_FOR_MAIN_CYCLE == 1 &&
    !preg_match('/clear_all_history\.php/', $_SERVER['REQUEST_URI']) &&
    !preg_match('/diagnostic\.php/', $_SERVER['REQUEST_URI']) &&
    !preg_match('/\/ajax\//', $_SERVER['REQUEST_URI']) &&
    !preg_match('/\/api/', $_SERVER['REQUEST_URI']) &&
    !preg_match('/admin\.php/', $_SERVER['REQUEST_URI']) &&
    !preg_match('/xray\.html/', $_SERVER['REQUEST_URI']) &&
    !defined('NO_DATABASE_CONNECTION')
) {

    $maincycleUpdate = (int)getGlobal('ThisComputer.cycle_mainRun');
    $maincycleTimeout = 60;
    $maincycleTimePassed = time() - $maincycleUpdate;
    if ($maincycleTimePassed > $maincycleTimeout) { //main cycle is offline
        if ($_GET['system_call']) {
            echo "Main cycle is down (timeout: $maincycleTimePassed)";
        } else {
            $roothtml = ROOTHTML;
            echo "<html><head>
<meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\" />
 <meta http-equiv=\"refresh\" content=\"10\">
<link rel=\"stylesheet\" href=\"{$roothtml}3rdparty/bootstrap/css/bootstrap.min.css\">
<link rel=\"stylesheet\" href=\"{$roothtml}3rdparty/bootstrap/css/bootstrap-theme.min.css\">
<script src=\"https://code.jquery.com/jquery-3.3.1.min.js\" type=\"text/javascript\"></script>
<script src=\"{$roothtml}3rdparty/bootstrap/js/bootstrap.min.js\"></script>
</head><body><div class=\"container\">";
            echo "&nbsp;<div class='alert alert-danger'>" . LANG_MAINCYCLEDOWN . "</div>";
            echo '<p>' . LANG_MAINCYCLEDOWN_DETAILS . '<br/>(timeout: ' . $maincycleTimePassed . ')</p>';
            echo "<div><a href='" . ROOTHTML . "diagnostic.php' target='_blank' class='btn btn-default'>" . LANG_SUBMIT_DIAGNOSTIC . "</a></div>&nbsp;";
            echo "<div>" . LANG_CONTROL_PANEL . ": <a href='" . ROOTHTML . "panel/xray.html?view_mode=services' class='btn btn-default'>Services</a>&nbsp;";
            echo "<a href='" . ROOTHTML . "panel/xray.html?view_mode=database' class='btn btn-default'>Database</a>&nbsp;";
            echo "<a href='" . ROOTHTML . "admin.php?md=panel&action=saverestore' class='btn btn-default'>" . LANG_SAVE_BACKUP . " / " . LANG_RESTORE . "</a>&nbsp;";
            echo "</div>&nbsp;";
            echo "</div></body></html>";
        }
        exit;
    }
}

if (isset($_SERVER['SERVER_ADDR']) && isset($_SERVER['SERVER_PORT'])) {
    Define('SERVER_URL', 'http://' . $_SERVER['HTTP_HOST']);
    Define('SERVER_ADDR', $_SERVER['SERVER_ADDR']);
} else {
    Define('SERVER_URL', 'http://localhost:80');
}

if (!defined('WEBSOCKETS_PORT'))
    Define('WEBSOCKETS_PORT', 8001);

// check external access
$home_network = '';
if (defined('SETTINGS_REMOTE_HOME_NETWORK') && SETTINGS_REMOTE_HOME_NETWORK != '') {
    $home_network = SETTINGS_REMOTE_HOME_NETWORK;
} elseif (defined('HOME_NETWORK') && HOME_NETWORK != '') {
    $home_network = HOME_NETWORK;
}

$ext_access_username = '';
if (defined('SETTINGS_REMOTE_EXT_ACCESS_USERNAME') && SETTINGS_REMOTE_EXT_ACCESS_USERNAME != '') {
    $ext_access_username = SETTINGS_REMOTE_EXT_ACCESS_USERNAME;
} elseif (defined('EXT_ACCESS_USERNAME') && EXT_ACCESS_USERNAME != '') {
    $ext_access_username = EXT_ACCESS_USERNAME;
}

$ext_access_password = '';
if (defined('SETTINGS_REMOTE_EXT_ACCESS_PASSWORD') && SETTINGS_REMOTE_EXT_ACCESS_PASSWORD != '') {
    $ext_access_password = SETTINGS_REMOTE_EXT_ACCESS_PASSWORD;
} elseif (defined('EXT_ACCESS_PASSWORD') && EXT_ACCESS_PASSWORD != '') {
    $ext_access_password = EXT_ACCESS_PASSWORD;
}

if ($home_network != ''
    && !isset($argv[0])
    && isset($_SERVER['REQUEST_URI'])
) {
    $home_network_pattern = preg_quote($home_network);
    $home_network_pattern = str_replace('\*', '[\d.]+', $home_network_pattern);
    $home_network_pattern = str_replace(',', ' ', $home_network_pattern);
    $home_network_pattern = str_replace('  ', ' ', $home_network_pattern);
    $home_network_pattern = str_replace(' ', '|', $home_network_pattern);

    $remoteAddr = $_SERVER["REMOTE_ADDR"];

    if (defined('LOCAL_IP') && LOCAL_IP != '') {
        $local_ip = LOCAL_IP;
    } else {
        $local_ip = '127.0.0.1';
    }

    $trustedProxies = defined('TRUSTED_PROXIES') && TRUSTED_PROXIES !== ''
        ? array_filter(array_map('trim', explode(',', TRUSTED_PROXIES)))
        : array('127.0.0.1', '::1');
    if (in_array($_SERVER['REMOTE_ADDR'], $trustedProxies, true) && getenv('HTTP_X_FORWARDED_FOR') != '') {
        $parts = explode(',', getenv('HTTP_X_FORWARDED_FOR'));
        $first = trim($parts[0]);
        if (filter_var($first, FILTER_VALIDATE_IP)) {
            $remoteAddr = $first;
        }
    }

    if (!preg_match('/^(?:' . $home_network_pattern . ')$/is', $remoteAddr) && $remoteAddr != $local_ip && trim($remoteAddr) != '::1') {
        if ($ext_access_username && $ext_access_password
            && hash_equals($ext_access_username, isset($_SERVER['PHP_AUTH_USER']) ? (string)$_SERVER['PHP_AUTH_USER'] : '')
            && hash_equals($ext_access_password, isset($_SERVER['PHP_AUTH_PW']) ? (string)$_SERVER['PHP_AUTH_PW'] : '')) {
            $data_message = $remoteAddr . " " . date("[d/m/Y:H:i:s]") . " Username and/or password valid. Login: " . $_SERVER['PHP_AUTH_USER'] . "\n";
            //DebMes($data_message, 'auth');
        } elseif (!$ext_access_username && !$ext_access_password) {
            $data_message = $remoteAddr . " " . date("[d/m/Y:H:i:s]") . " Username and/or password dont defined and dont needed" . "\n";
            //DebMes($data_message, 'auth');
        } else {
            header("WWW-Authenticate: Basic realm=\"" . PROJECT_TITLE . "\"");
            header("HTTP/1.0 401 Unauthorized");
            echo "Authorization required\n";
            $data_message = $remoteAddr . " " . date("[d/m/Y:H:i:s]") . " Username and/or password invalid. Login: " . $_SERVER['PHP_AUTH_USER'] . "\n";
            DebMes($data_message, 'auth');
            exit;
        }
    }
}
