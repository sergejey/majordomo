<?php

function isRebootRequired()
{
    $path_to_flag = ROOT . 'reboot';
    return file_exists($path_to_flag);
}

function setRebootRequired($reason = '')
{
    $path_to_flag = ROOT . 'reboot';
    if (!$reason) $reason = time();
    @SaveFile($path_to_flag, $reason);
}

function mjInternalSecret()
{
    static $secret = null;
    if ($secret !== null) return $secret;
    $file = ROOT . 'cms/cached/internal_secret';
    if (file_exists($file)) {
        $stored = trim((string)@file_get_contents($file));
        if ($stored !== '') return $secret = $stored;
    }
    $secret = function_exists('random_bytes') ? bin2hex(random_bytes(32)) : md5(uniqid('', true) . microtime(true));
    if (!@file_put_contents($file, $secret)) {
        $secret = hash('sha256', DB_NAME . '|' . BASE_URL);
    } else {
        @chmod($file, 0600);
    }
    return $secret;
}

function mjInternalSign($path, $params)
{
    $params = is_array($params) ? $params : array();
    ksort($params);
    return hash_hmac('sha256', $path . '|' . http_build_query($params), mjInternalSecret());
}

function mjMediaPathAllowed($file)
{
    $real = realpath($file);
    if ($real === false) return false;
    $collections = SQLSelect('SELECT PATH FROM collections');
    if (!is_array($collections)) return false;
    foreach ($collections as $collection) {
        $root = realpath($collection['PATH']);
        if ($root === false) continue;
        if ($real === $root || strpos($real, $root . DIRECTORY_SEPARATOR) === 0) return true;
    }
    return false;
}

function mjWsToken()
{
    return hash_hmac('sha256', 'majordomo-websocket', mjInternalSecret());
}

function mjEgressAllowed($url)
{
    $parts = parse_url($url);
    if (!$parts || !isset($parts['scheme'], $parts['host'])) {
        return false;
    }
    $scheme = strtolower($parts['scheme']);
    if ($scheme !== 'http' && $scheme !== 'https') {
        return false;
    }
    $host = strtolower($parts['host']);
    $baseHost = defined('BASE_URL') ? parse_url(BASE_URL, PHP_URL_HOST) : '';
    $baseHost = is_string($baseHost) ? strtolower($baseHost) : '';

    if ($host === 'metadata.google.internal' || $host === 'metadata' || $host === 'instance-data') {
        return false;
    }
    if ($host === '::1' || preg_match('/^127\./', $host)) {
        return $host === $baseHost;
    }

    $ip = filter_var($host, FILTER_VALIDATE_IP) ? $host : gethostbyname($host);
    if ($ip !== $host && filter_var($ip, FILTER_VALIDATE_IP)) {
        if (preg_match('/^169\.254\./', $ip) || $ip === '0.0.0.0') {
            return false;
        }
    } elseif (preg_match('/^169\.254\./', $host) || $host === '0.0.0.0') {
        return false;
    }
    return true;
}

function mjRequestAuthorized($path)
{
    if (isset($_GET['no_session'])) {
        return function_exists('mjInternalVerify') && mjInternalVerify($path, $_GET);
    }
    global $session;
    if (isset($session) && is_object($session) && !empty($session->data['AUTHORIZED'])) {
        return true;
    }
    $key = '';
    if (isset($_SERVER['HTTP_X_API_KEY'])) {
        $key = (string)$_SERVER['HTTP_X_API_KEY'];
    } elseif (isset($_GET['api_key'])) {
        $key = (string)$_GET['api_key'];
    }
    if ($key === '') return false;
    return hash_equals(mjInternalSecret(), $key);
}

function mjInternalVerify($path, $params)
{
    $params = is_array($params) ? $params : array();
    $sig = isset($params['_sig']) ? (string)$params['_sig'] : '';
    $ts = isset($params['_ts']) ? (int)$params['_ts'] : 0;
    if ($sig === '' || $ts <= 0 || abs(time() - $ts) > 300) return false;
    unset($params['_sig'], $params['_ts']);
    $expected = mjInternalSign($path, $params);
    return $expected !== '' && hash_equals($expected, $sig);
}

function resetRebootRequired()
{
    $path_to_flag = ROOT . 'reboot';
    if (file_exists($path_to_flag)) {
        @unlink($path_to_flag);
    }
}

function getSiteLanguages()
{
    return array(
        'en' => 'English',
        'ru' => 'Russian',
        'uk' => 'Ukrainian',
        'lt' => 'Lithuanian',
        'el' => 'Greek',
        'es' => 'Spanish',
        'et' => 'Estonian',
        'it' => 'Italian',
        'bg' => 'Bulgarian',
        'lv' => 'Latvian',
        'ro' => 'Romanian',
        'cs' => 'Czech',
        'zh' => 'Chinese',
        'pl' => 'Polish',
        'he' => 'Hebrew',
    );
}

function getSystemSerial($force_update = 0)
{
    $serial = gg('Serial');
    if (!$serial || $serial == '0' || $force_update) {
        $serial = '';
        if (IsWindowsOS()) {
            $data = exec('vol c:');
            if (preg_match('/[\w]+\-[\w]+/', $data, $m)) {
                $serial = strtolower($m[0]);
            }
        } else {
            $data = trim(exec("cat /proc/cpuinfo | grep Serial | cut -d '':'' -f 2"));
            if ($data == '') {
                $data = trim(exec("sudo cat /proc/cpuinfo | grep Serial | cut -d '':'' -f 2"));
            }
            $serial = ltrim($data, '0');
        }
        if (!$serial) {
            $serial = uniqid('uniq');
        }
        sg('Serial', $serial);
    }
    return $serial;
}

/**
 * Summary of processCommand
 * @param mixed $command Command
 * @return void
 */
function processCommand($command)
{
    global $pattern_matched;
    if (!$pattern_matched) {
        getObject("ThisComputer")->callMethod("commandReceived", array("command" => $command));
    }
}

/**
 * Summary of timeConvert
 * @param mixed $tm Time
 * @return int|string
 */
function timeConvert($tm)
{
    $tm = trim($tm);

    if (preg_match('/^(\d+):(\d+)$/', $tm, $m)) {
        $hour = $m[1];
        $minute = $m[2];
        $trueTime = mktime($hour, $minute, 0, (int)date('m'), (int)date('d'), (int)date('Y'));
    } elseif (preg_match('/^(\d+)$/', $tm, $m)) {
        $trueTime = $tm;
    }

    return $trueTime;
}


function getNumberWord($number, $suffix)
{
    $keys = array(2, 0, 1, 1, 1, 2);
    $mod = abs($number) % 100;
    $suffix_key = ($mod > 7 && $mod < 20) ? 2 : $keys[min($mod % 10, 5)];
    return $suffix[$suffix_key];
}

/**
 * Summary of timeNow
 * @param mixed $tm time (default 0)
 * @return string
 */
function timeNow($tm = 0)
{
    if (!$tm) {
        $tm = time();
    }

    $h = (int)date('G', $tm);
    $m = (int)date('i', $tm);
    $ms = '';

    if (LANG_HOURS_ARRAY and LANG_MINUTE_ARRAY) {
        $array = explode(',', LANG_HOURS_ARRAY);
        $hw = $h . ' ' . getNumberWord($h, $array);
        if ($m > 0) {
            $array = explode(',', LANG_MINUTE_ARRAY);
            $ms = $m . ' ' . getNumberWord($m, $array);
        }
    } else {
        $hw = date('H:i', $tm);
    }

    $res = trim($hw . " " . $ms);
    return $res;
}

/**
 * Summary of isWeekEnd
 * @return bool
 */
function isWeekEnd()
{
    if (date('w') == 0 || date('w') == 6)
        return true; // sunday, saturday


    return false;
}

/**
 * Summary of isWeekDay
 * @return bool
 */
function isWeekDay()
{
    if (IsWeekEnd())
        return false;

    return true;
}

/**
 * Summary of timeIs
 * @param mixed $tm Time
 * @return bool
 */
function timeIs($tm)
{
    if (date('H:i') == $tm)
        return true;

    return false;
}

/**
 * Summary of timeBefore
 * @param mixed $tm Time
 * @return bool
 */
function timeBefore($tm)
{
    $trueTime = timeConvert($tm);

    if (time() <= $trueTime)
        return true;

    return false;
}

/**
 * Summary of timeAfter
 * @param mixed $tm Time
 * @return bool
 */
function timeAfter($tm)
{
    $trueTime = timeConvert($tm);

    if (time() >= $trueTime)
        return true;

    return false;
}

/**
 * Summary of timeBetween
 * @param mixed $tm1 Time 1
 * @param mixed $tm2 Time 2
 * @return bool
 */
function timeBetween($tm1, $tm2)
{
    $trueTime1 = timeConvert($tm1);
    $trueTime2 = timeConvert($tm2);

    if ($trueTime1 > $trueTime2) {
        if ($trueTime2 < time()) {
            $trueTime2 += 24 * 60 * 60;
        } else {
            $trueTime1 -= 24 * 60 * 60;
        }
    }

    if ((time() >= $trueTime1) && (time() <= $trueTime2))
        return true;

    return false;
}

/**
 * Summary of addScheduledJob
 * @param mixed $title Title
 * @param mixed $commands Commands
 * @param mixed $datetime Date
 * @param mixed $expire Expire time (default 60)
 * @return mixed
 */
function addScheduledJob($title, $commands, $datetime, $expire = 1800)
{
    clearScheduledJob($title);
    $rec = array();
    $rec['TITLE'] = $title;
    $rec['COMMANDS'] = $commands;
    $rec['RUNTIME'] = date('Y-m-d H:i:s', $datetime);
    $rec['EXPIRE'] = date('Y-m-d H:i:s', $datetime + $expire);
    $rec['ID'] = SQLInsert('jobs', $rec);

    return $rec['ID'];
}

/**
 * Remove a scheduled job by its exact title.
 *
 * DbSafe() escapes '%' as '\%', which survives in a normal string literal
 * and prevents jobs with '%' in the title from being matched. DbSafe1()
 * only escapes quotes/backslashes, so the title is compared literally.
 * SQL wildcards are not supported here (see #526).
 *
 * @param mixed $title Exact job title
 * @return void
 */
function clearScheduledJob($title)
{
    SQLExec("DELETE FROM jobs WHERE TITLE = '" . DbSafe1($title) . "'");
}

/**
 * Delete job from schedule
 * @param mixed $id Job id
 * @return void
 */
function deleteScheduledJob($id)
{
    SQLExec("DELETE FROM jobs WHERE ID = " . (int)$id);
}


/**
 * Summary of setTimeOut
 * @param mixed $title Title
 * @param mixed $commands Commands
 * @param mixed $timeout Timeout
 * @return mixed
 */
function setTimeOut($title, $commands, $timeout = 0)
{
    startMeasure('setTimeout');
    $res = addScheduledJob($title, $commands, time() + $timeout);
    endMeasure('setTimeout');
    return $res;
}

/**
 * Summary of clearTimeOut
 * @param mixed $title Title
 * @return void
 */
function clearTimeOut($title)
{
    return clearScheduledJob($title);
}

/**
 * Summary of timeOutExists
 * @param mixed $title Title
 * @return int
 */
function timeOutExists($title)
{
    $job = SQLSelectOne("SELECT ID FROM jobs WHERE PROCESSED = 0 AND TITLE = '" . DbSafe1($title) . "'");
    if (!isset($job)) return false;
    return (int)$job['ID'];
}

/**
 * Summary of runScheduledJobs
 * @return void
 */
function runScheduledJobs()
{
    $now = date('Y-m-d H:i:s');
    $stale = date('Y-m-d H:i:s', time() - 300);
    SQLExec("DELETE FROM jobs WHERE EXPIRE <= '" . $now . "'");

    if (defined('JOBS_QUEUE_LIMIT') && (int)JOBS_QUEUE_LIMIT > 0) {
        $limit = (int)JOBS_QUEUE_LIMIT;
    } else {
        $limit = 100;
    }

    $sqlQuery = "SELECT *
                  FROM jobs
                 WHERE PROCESSED = 0
                   AND EXPIRED   = 0
                   AND (STARTED IS NULL OR STARTED <= '" . $stale . "')
                   AND RUNTIME   <= '" . $now . "'
                 ORDER BY RUNTIME, ID
                 LIMIT " . $limit;

    $jobs = SQLSelect($sqlQuery);
    $total = count($jobs);

    for ($i = 0; $i < $total; $i++) {
        $jobs[$i]['STARTED'] = date('Y-m-d H:i:s');
        SQLExec("UPDATE jobs SET STARTED='" . $jobs[$i]['STARTED'] . "' WHERE ID=" . (int)$jobs[$i]['ID'] . " AND PROCESSED=0 AND (STARTED IS NULL OR STARTED <= '" . $stale . "')");
        $claimed_job = SQLSelectOne("SELECT ID FROM jobs WHERE ID=" . (int)$jobs[$i]['ID'] . " AND STARTED='" . DBSafe($jobs[$i]['STARTED']) . "' AND PROCESSED=0");
        if (!isset($claimed_job['ID'])) {
            continue;
        }

        if ($jobs[$i]['COMMANDS'] != '') {
            $url = BASE_URL . '/objects/?system_call=1&job=' . $jobs[$i]['ID'] . '&title=' . urlencode($jobs[$i]['TITLE']);
            $result = trim(getURL($url, 0));
            $result = preg_replace('/<!--.+-->/is', '', $result);
            if (!preg_match('/OK$/', $result)) {
                DebMes(sprintf('Error executing job %s (%s): %s', $jobs[$i]['TITLE'], $jobs[$i]['ID'], $result) . ' (' . __FILE__ . ')', 'errors');
                SQLExec("UPDATE jobs SET STARTED=NULL, RUNTIME='" . date('Y-m-d H:i:s', time() + 5) . "' WHERE ID=" . (int)$jobs[$i]['ID'] . " AND PROCESSED=0");
                continue;
            }
        }
        SQLExec("UPDATE jobs SET PROCESSED=1 WHERE ID=" . (int)$jobs[$i]['ID']);
    }
}

/**
 * Summary of textToNumbers
 * @param mixed $text Text
 * @return mixed
 */
function textToNumbers($text)
{
    $newtext = ($text);

    return $newtext;
}

/**
 * Summary of recognizeTime
 * @param mixed $text Text
 * @param mixed $newText New text
 * @return array|double|int
 */
function recognizeTime($text, &$newText = '')
{
    $result = 0;
    $found = 0;
    $new_time = time();
    #$text = ($text); #???
    $text = trim($text);

    if (preg_match('/' . LANG_PATTERN_DO_AFTER . ' (\d+) ' . LANG_PATTERN_SECOND . '.?/isu', $text, $m)) {
        $new_time = time() + $m[1];
        $newText = trim(str_replace($m[0], '', $text));
        $found = 1;
    } elseif (preg_match('/' . LANG_PATTERN_DO_AFTER . ' (\d+) ' . LANG_PATTERN_MINUTE . '.?/isu', $text, $m)) {
        $new_time = time() + $m[1] * 60;
        $newText = trim(str_replace($m[0], '', $text));
        $found = 1;
    } elseif (preg_match('/' . LANG_PATTERN_DO_AFTER . ' (\d+) ' . LANG_PATTERN_HOUR . '.?/isu', $text, $m)) {
        $new_time = time() + $m[1] * 60 * 60;
        $newText = trim(str_replace($m[0], '', $text));
        $found = 1;
    } elseif (preg_match('/' . LANG_PATTERN_DO_FOR . ' (\d+):(\d+)/isu', $text, $m)) {
        $new_time = mktime($m[1], $m[2], 0, (int)date('m'), (int)date('d'), (int)date('Y'));
        $newText = trim(str_replace($m[0], '', $text));
        $found = 1;
    }

    #$newText = ($newText); #???

    if ($found) {
        $result = $new_time;
    }

    return $result;
}

/**
 * Summary of playSound
 * @param mixed $filename File name
 * @param mixed $exclusive Exclusive (default 0)
 * @param mixed $priority Priority (default 0)
 * @return void
 */
function playSound($filename, $exclusive = 0, $priority = 0)
{
    global $ignoreSound;

    if (file_exists(ROOT . 'cms/sounds/' . $filename . '.mp3'))
        $filename = ROOT . 'cms/sounds/' . $filename . '.mp3';
    elseif (file_exists(ROOT . 'cms/sounds/' . $filename))
        $filename = ROOT . 'cms/sounds/' . $filename;

    if (defined('SETTINGS_HOOK_BEFORE_PLAYSOUND') && SETTINGS_HOOK_BEFORE_PLAYSOUND != '')
        eval(SETTINGS_HOOK_BEFORE_PLAYSOUND);

    if (!$ignoreSound) {
        if (file_exists($filename)) {
            // time of the last local playback: lets scenarios avoid overlapping sounds
            setGlobal('lastPlayTime', time());
            if (IsWindowsOS())
                safe_exec(DOC_ROOT . '/rc/madplay.exe ' . $filename, $exclusive, $priority);
            else {
                if (defined('AUDIO_PLAYER') && AUDIO_PLAYER != '') {
                    $audio_player = AUDIO_PLAYER;
                } else {
                    $audio_player = 'mplayer';
                }
                safe_exec($audio_player . ' ' . $filename . " >/dev/null 2>&1", $exclusive, $priority);
            }

        }
    }

    if (defined('SETTINGS_HOOK_AFTER_PLAYSOUND') && SETTINGS_HOOK_AFTER_PLAYSOUND != '')
        eval(SETTINGS_HOOK_AFTER_PLAYSOUND);
}

/**
 * Summary of runScript
 * @param mixed $id ID
 * @param mixed $params Params (default '')
 * @return mixed
 */
function runScript($id, $params = '')
{
    include_once(DIR_MODULES . 'scripts/scripts.class.php');
    $sc = new scripts();
    return $sc->runScript($id, $params);
}


function runScriptSafe($id, $params = 0)
{
    startMeasure('runScriptSafe');
    $current_call = 'script.' . $id;
    $call_stack = array();
    $raiseEvent = '';
    $run_SafeScript = '';

    if (is_array($params)) {
        if (isset($params['m_c_s']) && is_array($params['m_c_s']) && !empty($params['m_c_s'])) {
            $call_stack = $params['m_c_s'];
        }
        if (isset($params['r_s_s']) && !empty($params['r_s_s'])) {
            $run_SafeScript = $params['r_s_s'];
        }
        $raiseEvent = isset($params['raiseEvent']) ? $params['raiseEvent'] : '';
        unset($params['raiseEvent']);
        unset($params['r_s_s']);
        unset($params['m_c_s']);
        $current_call .= '.' . md5(json_encode($params));
    }
    if (isset($_SERVER['REQUEST_URI']) && ($_SERVER['REQUEST_URI'] != '')) {
        if (isset($_GET['m_c_s']) && is_array($_GET['m_c_s']) && !empty($_GET['m_c_s'])) {
            $call_stack = $_GET['m_c_s'];
        }
        $raiseEvent = isset($_GET['raiseEvent']) ? $_GET['raiseEvent'] : '';
        $run_SafeScript = isset($_GET['r_s_s']) ? $_GET['r_s_s'] : false;
        if (is_array($call_stack) && in_array($current_call, $call_stack)) {
            $call_stack[] = $current_call;
            DebMes("Warning: cross-linked call of " . $current_call . "\nlog:\n" . implode(" -> \n", $call_stack), 'scripts');
            return 0;
        }
    }

    if (!is_array($params)) {
        $params = array();
    }

    $call_stack[] = $current_call;
    $params['raiseEvent'] = $raiseEvent;
    $params['m_c_s'] = $call_stack;
    $params['r_s_s'] = $run_SafeScript;

    if (isset($_SERVER['REQUEST_URI']) && ($_SERVER['REQUEST_URI'] != '') && !$raiseEvent && $run_SafeScript) {
        $result = runScript($id, $params);
    } else {
        $params['r_s_s'] = 1;
        $result = callAPI('/api/script/' . urlencode($id), 'GET', $params);
    }
    endMeasure('runScriptSafe');
    return $result;
}

/**
 * Summary of callScript
 * @param mixed $id ID
 * @param mixed $params Params (default '')
 * @return void
 */
function callScript($id, $params = '')
{
    runScript($id, $params);
}

function getURLBackground($url, $cache = 0, $username = '', $password = '')
{
    //DebMes("URL: ".$url,'debug1');
    getURL($url, $cache, $username, $password, true);
    return true;
}

/**
 * Summary of getURL
 * @param mixed $url Url
 * @param mixed $cache Cache (default 0)
 * @param mixed $username User name (default '')
 * @param mixed $password Password (default '')
 * @return mixed
 */
function getURL($url, $cache = 0, $username = '', $password = '', $background = false, $curl_options = 0)
{
    if (!mjEgressAllowed($url)) {
        DebMes("Blocked egress URL: $url", 'egress');
        return '';
    }
    startMeasure('getURL');
    $filename_part = preg_replace('/\W/is', '_', str_replace('http://', '', $url));
    if (strlen($filename_part) > 200) {
        $filename_part = substr($filename_part, 0, 200) . md5($filename_part);
    }
    $cache_file = ROOT . 'cms/cached/urls/' . $filename_part . '.html';

    if (!$cache || !is_file($cache_file) || ((time() - filemtime($cache_file)) > $cache)) {
        try {

            //DebMes('Geturl started for '.$url. ' Source: ' .debug_backtrace()[1]['function'], 'geturl');
            startMeasure('curl_prepare');
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            if (defined('CURLPROTO_HTTP')) {
                @curl_setopt($ch, CURLOPT_PROTOCOLS, CURLPROTO_HTTP | CURLPROTO_HTTPS);
                @curl_setopt($ch, CURLOPT_REDIR_PROTOCOLS, CURLPROTO_HTTP | CURLPROTO_HTTPS);
            }
            // Referer = origin of the target URL; some devices/sites reject requests without it
            curl_setopt($ch, CURLOPT_REFERER, preg_replace("|(https?://[^/]+).*$|i", "$1", $url));
            // fixed modern User-Agent (old Firefox/32 UA is blocked by some services); the browser's UA is not passed:
            // the result must not depend on whether getURL() was called from web or from a cycle
            curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:140.0) Gecko/20100101 Firefox/140.0');
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10); // connection timeout
            curl_setopt($ch, CURLOPT_MAXREDIRS, 2);
            @curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 45);  // operation timeout 45 seconds
            if ($background) {
                curl_setopt($ch, CURLOPT_NOSIGNAL, 1);
                curl_setopt($ch, CURLOPT_TIMEOUT_MS, 50);
            }

            $auth_digest = false;
            if ($username != '' || $password != '') {
                // Basic is sent right away, as before (CURLAUTH_BASIC | CURLAUTH_DIGEST would send the first request
                // without credentials). Digest (IP cameras, e.g. Dahua/Hikvision) - one retry below if the server asks for it
                curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
                curl_setopt($ch, CURLOPT_USERPWD, $username . ":" . $password);
                if (!$background) {
                    curl_setopt($ch, CURLOPT_HEADERFUNCTION, function ($ch, $header) use (&$auth_digest) {
                        if (stripos($header, 'WWW-Authenticate:') === 0 && stripos($header, 'Digest') !== false) {
                            $auth_digest = true;
                        }
                        return strlen($header);
                    });
                }
            }

            $url_parsed = parse_url($url);
            $host = $url_parsed['host'];

            $use_proxy = false;
            if (defined('USE_PROXY') && USE_PROXY != '') {
                $use_proxy = true;
            }

            if ($host == '127.0.0.1' || $host == 'localhost') {
                $use_proxy = false;
            } else {
                // do not use cookie for local calls
                $tmpfname = ROOT . 'cms/cached/cookie_' . str_replace('.', '_', $host) . '.txt';
                curl_setopt($ch, CURLOPT_COOKIEJAR, $tmpfname);
                curl_setopt($ch, CURLOPT_COOKIEFILE, $tmpfname);
            }


            if ($use_proxy && defined('HOME_NETWORK') && HOME_NETWORK != '') {
                $p = preg_quote(HOME_NETWORK);
                $p = str_replace('\*', '\d+?', $p);
                $p = str_replace(',', ' ', $p);
                $p = str_replace('  ', ' ', $p);
                $p = str_replace(' ', '|', $p);
                if (preg_match('/' . $p . '/is', $host)) {
                    $use_proxy = false;
                }
            }

            if ($use_proxy) {
                curl_setopt($ch, CURLOPT_PROXY, USE_PROXY);
                if (defined('USE_PROXY_AUTH') && USE_PROXY_AUTH != '') {
                    curl_setopt($ch, CURLOPT_PROXYUSERPWD, USE_PROXY_AUTH);
                }
            }

            endMeasure('curl_prepare');
            startMeasure('curl_exec');

            if (is_array($curl_options)) {
                $blocked_curl_options = array(CURLOPT_URL, CURLOPT_SSL_VERIFYPEER, CURLOPT_SSL_VERIFYHOST, CURLOPT_FOLLOWLOCATION, CURLOPT_PROXY, CURLOPT_PROXYUSERPWD);
                foreach ($curl_options as $k => $v) {
                    if (in_array($k, $blocked_curl_options, true)) continue;
                    curl_setopt($ch, $k, $v);
                }
            }
            $result = curl_exec($ch);
            // Basic rejected and the server offers Digest: repeat once with Digest (unless the caller set its own auth)
            if ($auth_digest && curl_getinfo($ch, CURLINFO_HTTP_CODE) == 401
                && !(is_array($curl_options) && isset($curl_options[CURLOPT_HTTPAUTH]))) {
                curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_DIGEST);
                $result = curl_exec($ch);
            }

            endMeasure('curl_exec');

            startMeasure('curl_post');
            if (!$background && curl_errno($ch)) {
                $errorInfo = curl_strerror(curl_errno($ch));
                $info = curl_getinfo($ch);
                $backtrace = debug_backtrace();
                $callSource = $backtrace[1]['function'];
                DebMes("GetURL to $url (source " . $callSource . ") finished with error: \n" . $errorInfo . "\n" . json_encode($info), 'geturl_error');
            }
            mjdCurlClose($ch);
            endMeasure('curl_post');


        } catch (Exception $e) {
            registerError('geturl', $url . ' ' . get_class($e) . ', ' . $e->getMessage());
        }

        if ($cache > 0) {
            CreateDir(ROOT . 'cms/cached/urls');
            SaveFile($cache_file, $result);
        }
    } else {
        $result = LoadFile($cache_file);
    }


    endMeasure('getURL');

    return $result;
}

function postURLBackground($url, $query = array(), $cache = 0, $username = '', $password = '')
{
    //DebMes("URL: ".$url,'debug1');
    postURL($url, $query, $cache, $username, $password, true);
}

/**
 * Summary of postURL
 * @param mixed $url Url
 * @param mixed $query query
 * @param mixed $cache Cache (default 0)
 * @param mixed $username User name (default '')
 * @param mixed $password Password (default '')
 * @return mixed
 */
function postURL($url, $query = array(), $cache = 0, $username = '', $password = '', $background = false)
{
    if (!mjEgressAllowed($url)) {
        DebMes("Blocked egress URL: $url", 'egress');
        return '';
    }
    startMeasure('postURL');
    // DebMes($url,'urls');
    $filename_part = preg_replace('/\W/is', '_', str_replace('http://', '', $url));
    if (strlen($filename_part) > 200) {
        $filename_part = substr($filename_part, 0, 200) . md5($filename_part);
    }
    $cache_file = ROOT . 'cms/cached/urls/' . $filename_part . '.html';

    if (!$cache || !is_file($cache_file) || ((time() - filemtime($cache_file)) > $cache)) {
        try {

            //DebMes('Geturl started for '.$url. ' Source: ' .debug_backtrace()[1]['function'], 'geturl');
            startMeasure('curl_prepare');
            $ch = curl_init();
            @curl_setopt($ch, CURLOPT_URL, $url);
            if (defined('CURLPROTO_HTTP')) {
                @curl_setopt($ch, CURLOPT_PROTOCOLS, CURLPROTO_HTTP | CURLPROTO_HTTPS);
                @curl_setopt($ch, CURLOPT_REDIR_PROTOCOLS, CURLPROTO_HTTP | CURLPROTO_HTTPS);
            }
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $query);
            curl_setopt($ch, CURLOPT_REFERER, preg_replace("|(https?://[^/]+).*$|i", "$1", $url));
            curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:140.0) Gecko/20100101 Firefox/140.0');
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10); // connection timeout
            curl_setopt($ch, CURLOPT_MAXREDIRS, 2);
            @curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 45);  // operation timeout 45 seconds

            if ($background) {
                curl_setopt($ch, CURLOPT_NOSIGNAL, 1);
                curl_setopt($ch, CURLOPT_TIMEOUT_MS, 300);
                curl_setopt($ch, CURLOPT_HTTPHEADER, array('Expect:'));
            }

            $auth_digest = false;
            if ($username != '' || $password != '') {
                // Basic is sent right away, as before (CURLAUTH_BASIC | CURLAUTH_DIGEST would send the first request
                // without credentials). Digest (IP cameras, e.g. Dahua/Hikvision) - one retry below if the server asks for it
                curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
                curl_setopt($ch, CURLOPT_USERPWD, $username . ":" . $password);
                if (!$background) {
                    curl_setopt($ch, CURLOPT_HEADERFUNCTION, function ($ch, $header) use (&$auth_digest) {
                        if (stripos($header, 'WWW-Authenticate:') === 0 && stripos($header, 'Digest') !== false) {
                            $auth_digest = true;
                        }
                        return strlen($header);
                    });
                }
            }

            $url_parsed = parse_url($url);
            $host = $url_parsed['host'];

            $use_proxy = false;
            if (defined('USE_PROXY') && USE_PROXY != '') {
                $use_proxy = true;
            }

            if ($host == '127.0.0.1' || $host == 'localhost') {
                $use_proxy = false;
            }

            if ($use_proxy && defined('HOME_NETWORK') && HOME_NETWORK != '') {
                $p = preg_quote(HOME_NETWORK);
                $p = str_replace('\*', '\d+?', $p);
                $p = str_replace(',', ' ', $p);
                $p = str_replace('  ', ' ', $p);
                $p = str_replace(' ', '|', $p);
                if (preg_match('/' . $p . '/is', $host)) {
                    $use_proxy = false;
                }
            }

            if ($use_proxy) {
                curl_setopt($ch, CURLOPT_PROXY, USE_PROXY);
                if (defined('USE_PROXY_AUTH') && USE_PROXY_AUTH != '') {
                    curl_setopt($ch, CURLOPT_PROXYUSERPWD, USE_PROXY_AUTH);
                }
            }

            $tmpfname = ROOT . 'cms/cached/cookie.txt';
            curl_setopt($ch, CURLOPT_COOKIEJAR, $tmpfname);
            curl_setopt($ch, CURLOPT_COOKIEFILE, $tmpfname);

            endMeasure('curl_prepare');
            startMeasure('curl_exec');
            $result = curl_exec($ch);
            // Basic rejected and the server offers Digest: repeat once with Digest
            if ($auth_digest && curl_getinfo($ch, CURLINFO_HTTP_CODE) == 401) {
                curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_DIGEST);
                $result = curl_exec($ch);
            }
            endMeasure('curl_exec');


            startMeasure('curl_post');
            if (!$background && curl_errno($ch)) {
                $errorInfo = curl_error($ch);
                $info = curl_getinfo($ch);
                $backtrace = debug_backtrace();
                $callSource = $backtrace[1]['function'];
                DebMes("GetURL to $url (source " . $callSource . ") finished with error: \n" . $errorInfo . "\n" . json_encode($info), 'geturl_error');
            }
            mjdCurlClose($ch);
            endMeasure('curl_post');


        } catch (Exception $e) {
            registerError('geturl', $url . ' ' . get_class($e) . ', ' . $e->getMessage());
        }

        if ($cache > 0) {
            CreateDir(ROOT . 'cms/cached/urls');
            SaveFile($cache_file, $result);
        }
    } else {
        $result = LoadFile($cache_file);
    }


    endMeasure('postURL');

    return $result;
}

/**
 * Summary of safe_exec
 * @param mixed $command Command
 * @param mixed $exclusive Exclusive (default 0)
 * @param mixed $priority Priority (default 0)
 * @param mixed $on_complete On_Complete code (default '')
 * @return mixed
 */
function safe_exec($command, $exclusive = 0, $priority = 0, $on_complete = '')
{
    $rec = array();

    $rec['ADDED'] = date('Y-m-d H:i:s');
    $rec['COMMAND'] = $command;
    $rec['EXCLUSIVE'] = (int)$exclusive;
    $rec['PRIORITY'] = (int)$priority;
    $rec['ON_COMPLETE'] = $on_complete;

    $rec['ID'] = SQLInsert('safe_execs', $rec);
    return $rec['ID'];
}

/**
 * Summary of execInBackground
 * @param mixed $cmd Command
 * @return void
 */
function execInBackground($cmd)
{
    if (IsWindowsOS()) {
        //pclose(popen("start /B ". $cmd, "r"));
        try {
            //pclose(popen("start /B ". $cmd, "r"));
            if (class_exists('COM')) {
                $WshShell = new COM("WScript.Shell");
                $oExec = $WshShell->Run("cmd /C \"" . $cmd . "\"", 0, false);
            } else {
                system($cmd);
            }
        } catch (Exception $e) {
            DebMes('Error: exception ' . get_class($e) . ', ' . $e->getMessage() . '.');
        }
    } else {
        try {
            exec($cmd . " > /dev/null &");
        } catch (Exception $e) {
            DebMes('Error: exception ' . get_class($e) . ', ' . $e->getMessage() . '.');
        }
    }
}

/**
 * Summary of isOnline
 * @param mixed $host Host
 * @return int
 */
function isOnline($host)
{
    $sqlQuery = "SELECT *
                  FROM pinghosts
                 WHERE HOSTNAME = '" . DBSafe($host) . "'
                    OR TITLE =    '" . DBSafe($host) . "'";

    $rec = SQLSelectOne($sqlQuery);
    if (!$rec['STATUS'] || $rec['STATUS'] == 2) {
        return 0;
    } else {
        return 1;
    }
}

/**
 * Summary of checkAccess
 * @param mixed $object_type Object type
 * @param mixed $object_id Object ID
 * @return bool
 */
function checkAccess($object_type, $object_id)
{

    global $access_rules_cached;

    startMeasure('checkAccess');

    if (!isset($access_rules_cached)) {
        $all_rules = SQLSelect("SELECT OBJECT_TYPE, OBJECT_ID FROM security_rules");
        foreach ($all_rules as $rule) {
            $access_rules_cached[$rule['OBJECT_TYPE'] . $rule['OBJECT_ID']] = 1;
        }
    }

    if (!isset($access_rules_cached[$object_type . $object_id])) {
        endMeasure('checkAccess');
        return true;
    }

    include_once(DIR_MODULES . 'security_rules/security_rules.class.php');
    $sc = new security_rules();
    $result = $sc->checkAccess($object_type, $object_id);
    endMeasure('checkAccess');
    return $result;
}

function checkAccessDefined($object_type, $object_id)
{
    $rec = SQLSelectOne("SELECT ID FROM security_rules WHERE OBJECT_TYPE='" . DBSafe($object_type) . "' AND OBJECT_ID=" . (int)$object_id);
    if ($rec['ID']) return true;
    return false;
}

function checkAccessCopy($object_type, $src_id, $dst_id)
{
    $rec = SQLSelectOne("SELECT * FROM security_rules WHERE OBJECT_TYPE='" . DBSafe($object_type) . "' AND OBJECT_ID=" . (int)$src_id);
    if ($rec['ID']) {
        SQLExec("DELETE FROM security_rules WHERE OBJECT_TYPE='" . DBSafe($object_type) . "' AND OBJECT_ID=" . (int)$dst_id);
        unset($rec['ID']);
        $rec['OBJECT_ID'] = (int)$dst_id;
        SQLInsert('security_rules', $rec);
    }
}

/**
 * Summary of registerError
 * @param mixed $code Code (default 'custom')
 * @param mixed $details Details (default '')
 * @return void
 */
function registerError($code = 'custom', $details = '')
{

    $e = new \Exception;
    $backtrace = $e->getTraceAsString();
    if (isset($_SERVER['REQUEST_URI'])) {
        $url = $_SERVER['REQUEST_URI'];
    } else {
        $url = 'n/a';
    }
    DebMes("Error registered (type: $code):\n" . $details . "\nURL: $url\nBacktrace:\n" . $backtrace, 'errors');
    $code = trim($code);

    if ($code == 'sql') {
        return 0;
    }

    $error_rec = SQLSelectOne("SELECT * FROM system_errors WHERE CODE = '" . DBSafe($code) . "'");

    if (!$error_rec['ID']) {
        $error_rec['CODE'] = $code;
        $error_rec['KEEP_HISTORY'] = 1;
        $error_rec['ID'] = SQLInsert('system_errors', $error_rec);
    }

    $error_rec['LATEST_UPDATE'] = date('Y-m-d H:i:s');
    @$error_rec['ACTIVE'] = (int)$error_rec['ACTIVE'] + 1;
    SQLUpdate('system_errors', $error_rec);

    $history_rec = array();
    $history_rec['ERROR_ID'] = $error_rec['ID'];
    $history_rec['COMMENTS'] = $details . "\nBacktrace:\n" . $backtrace;
    $history_rec['ADDED'] = $error_rec['LATEST_UPDATE'];

    //Temporary disabled
    /*
    $xrayUrl = BASE_URL . ROOTHTML.'popup/xray.html?ajax=1&md=xray&op=getcontent&view_mode=';
    $history_rec['PROPERTIES_DATA'] = getURL($xrayUrl, 0);
    $history_rec['METHODS_DATA']    = getURL($xrayUrl . 'methods', 0);
    $history_rec['SCRIPTS_DATA']    = getURL($xrayUrl . 'scripts', 0);
    $history_rec['TIMERS_DATA']     = getURL($xrayUrl . 'timers', 0);
    $history_rec['EVENTS_DATA']     = getURL($xrayUrl . 'events', 0);
    $history_rec['DEBUG_DATA']      = getURL($xrayUrl . 'debmes', 0);
     */
    $history_rec['ID'] = SQLInsert('system_errors_data', $history_rec);

    if (!$error_rec['KEEP_HISTORY']) {
        SQLExec("DELETE FROM system_errors_data WHERE ERROR_ID=" . (int)$error_rec['ID'] . " AND ID != '" . $history_rec['ID'] . "'");
    } elseif (defined('SETTINGS_ERRORS_KEEP_HISTORY') && SETTINGS_ERRORS_KEEP_HISTORY > 0) {
        SQLExec("DELETE FROM system_errors_data WHERE ADDED<'" . date('Y-m-d H:i:s', time() - SETTINGS_ERRORS_KEEP_HISTORY * 24 * 60 * 60) . "'");
    } else {
        $tmp = SQLSelect("SELECT ID FROM system_errors_data WHERE ERROR_ID=" . (int)$error_rec['ID'] . " ORDER BY ID DESC LIMIT 50");
        if ($tmp[0]['ID'] && count($tmp) == 50) {
            $tmp = array_reverse($tmp);
            SQLExec("DELETE FROM system_errors_data WHERE ERROR_ID=" . (int)$error_rec['ID'] . " AND ID<" . $tmp[0]['ID']);
        }

    }
}

/**
 * Возвращает true если ОС - Windows
 * @return bool
 */
function IsWindowsOS()
{
    if (substr(php_uname(), 0, 7) === "Windows")
        return true;

    return false;
}

/**
 * Summary of makePayload
 * @param mixed $data Data
 * @return string
 */
function makePayload($data)
{
    $res = '';
    foreach ($data as $v) {
        $res .= chr($v);
    }

    return $res;
}

/**
 * Summary of HexStringToArray
 * @param mixed $buf Buffer
 * @return array
 */
function HexStringToArray($buf)
{
    $res = array();
    $bufLength = strlen($buf) - 1;

    for ($i = 0; $i < $bufLength; $i += 2) {
        $res[] = (hexdec($buf[$i] . $buf[$i + 1]));
    }

    return $res;
}

/**
 * Summary of HexStringToString
 * @param mixed $buf Buf
 * @return string
 */
function HexStringToString($buf)
{
    $res = '';
    $bufLength = strlen($buf) - 1;
    for ($i = 0; $i < $bufLength; $i += 2) {
        $res .= chr(hexdec($buf[$i] . $buf[$i + 1]));
    }

    return $res;
}

/**
 * Summary of binaryToString
 * @param mixed $buf Buf
 * @return string
 */
function binaryToString($buf)
{
    $res = '';
    $bufLength = strlen($buf);

    for ($i = 0; $i < $bufLength; $i++) {
        $num = dechex(ord($buf[$i]));
        if (strlen($num) == 1) {
            $num = '0' . $num;
        }

        $res .= $num;
    }

    return $res;
}

function verbose_log($data)
{
    if (defined('VERBOSE_LOG') && VERBOSE_LOG == 1) {
        if (defined('VERBOSE_LOG_IGNORE') && VERBOSE_LOG_IGNORE != '') {
            $tmp = explode(',', VERBOSE_LOG_IGNORE);
            $total = count($tmp);
            for ($i = 0; $i < $total; $i++) {
                $regex = trim($tmp[$i]);
                if (preg_match('/' . $regex . '/is', $data)) {
                    return;
                }
            }
        }
        global $verbose_thread_id;
        global $argv;
        if (!isset($verbose_thread_id)) {
            $verbose_thread_id = date('H:i:s') . '_' . rand(1000, 9999);
            $cmd = '';
            if ($_SERVER['REQUEST_URI'] != '') {
                $cmd = $_SERVER['REQUEST_METHOD'] . ' ' . $_SERVER['REQUEST_URI'];
            } elseif ($argv[0] != '') {
                $cmd = implode(' ', $argv);
                $verbose_thread_id .= '_' . basename($argv[0]);
            }
            DebMes('th_' . $verbose_thread_id . ' start ' . $cmd, 'verbose');
        }
        $bt = debug_backtrace();
        $total_bt = count($bt);
        $max_bt = 5;
        //$bt = array_reverse($bt);
        $bt = array_slice($bt, 1, $max_bt);
        $total = count($bt);
        if ($total > 0) {
            $res_trace = array();
            for ($i = 0; $i < $total; $i++) {
                $res_trace[] = $bt[$i]['function'];
            }
            if ($total_bt > ($max_bt + 1)) {
                $res_trace[] = '...';
            }
            $data = $data . ' (' . implode('<', $res_trace) . ')';
        }
        DebMes('th_' . $verbose_thread_id . ' ' . $data, 'verbose');
    }
}

/**
 * Title
 * @return string
 */
function return_memory_usage()
{
    $size = memory_get_usage(true);
    $unit = array('b', 'kb', 'mb', 'gb', 'tb', 'pb');
    return @round($size / pow(1024, ($i = floor(log($size, 1024)))), 2) . ' ' . $unit[$i];
}

function getPassedText($updatedTime)
{
    if (!is_int($updatedTime)) {
        $updatedTime = strtotime($updatedTime);
    }
    $passed = time() - $updatedTime;
    $passedText = '';
    if ($passed < 10) {
        $passedText = LANG_DEVICES_PASSED_NOW;
    } elseif ($passed < 60) {
        $passedText = $passed . ' ' . LANG_DEVICES_PASSED_SECONDS_AGO;
    } elseif ($passed < 60 * 60) {
        $passedText = round($passed / 60) . ' ' . LANG_DEVICES_PASSED_MINUTES_AGO;
    } elseif ($passed < 20 * 60 * 60) {
        //just time
        $passedText = date('H:i', $updatedTime);
    } else {
        //time and date
        $passedText = date('d.m.Y H:i', $updatedTime);
    }
    return $passedText;
}

/**
 * Encode/Decode a string for safe transfer to a URL
 * @param mixed $string String
 * @return string
 */
function urlsafe_b64encode($string)
{
    $data = base64_encode($string);
    $data = str_replace(array('+', '/', '='), array('-', '_', ''), $data);
    $data = urlencode($data);
    return $data;
}

function urlsafe_b64decode($string)
{
    $data = urldecode($string);
    $data = str_replace(array('-', '_'), array('+', '/'), $data);
    $mod4 = strlen($data) % 4;
    if ($mod4) {
        $data .= substr('====', $mod4);
    }
    return base64_decode($data);
}

function rgbToHsv($r, $g, $b)
{
    $r /= 255;
    $g /= 255;
    $b /= 255;
    $max = max($r, $g, $b);
    $min = min($r, $g, $b);
    $h;
    $s;
    $v;
    $d = $max - $min;
    if ($max == $min) $h = 0;
    else {
        if ($max == $r) {
            $h = 60 * (($g - $b) / $d);
            if ($g < $b) $h += 360;
        } elseif ($max == $g) {
            $h = 60 * (($b - $r) / $d) + 120;
        } elseif ($max == $b) {
            $h = 60 * (($r - $g) / $d) + 240;
        }
    }
    if ($max == 0) $s = 0;
    else $s = 1 - ($min / $max);
    $v = $max;
    return array(round($h, 2), round($s, 2), round($v, 2));
}

function hsvToRgb($h, $s, $v)
{
    $r;
    $g;
    $b;
    $h = intval($h);
    if ($h < 0) $h = 0;
    if ($h > 360) $h = 360;

    $Vmin = ((100 - $s) * $v) / 100;
    $a = ($v - $Vmin) * (($h % 60) / 60);
    $Vinc = $Vmin + $a;
    $Vdec = $v - $a;
    $Hi = intval($h / 60) % 6;
    if ($Hi == 0) {
        $r = $v;
        $g = $Vinc;
        $b = $Vmin;
    } elseif ($Hi == 1) {
        $r = $Vdec;
        $g = $v;
        $b = $Vmin;
    } elseif ($Hi == 2) {
        $r = $Vmin;
        $g = $v;
        $b = $Vinc;
    } elseif ($Hi == 3) {
        $r = $Vmin;
        $g = $Vdec;
        $b = $v;
    } elseif ($Hi == 4) {
        $r = $Vinc;
        $g = $Vmin;
        $b = $v;
    } elseif ($Hi == 5) {
        $r = $v;
        $g = $Vmin;
        $b = $Vdec;
    }

    $r = intval(($r * 255) / 100);
    $g = intval(($g * 255) / 100);
    $b = intval(($b * 255) / 100);

    return array($r, $g, $b);
}

function hexToHsv($hex)
{
    $hex = str_replace('#', '', $hex);
    $length = strlen($hex);
    $rgb['r'] = hexdec($length == 6 ? substr($hex, 0, 2) : ($length == 3 ? str_repeat(substr($hex, 0, 1), 2) : 0));
    $rgb['g'] = hexdec($length == 6 ? substr($hex, 2, 2) : ($length == 3 ? str_repeat(substr($hex, 1, 1), 2) : 0));
    $rgb['b'] = hexdec($length == 6 ? substr($hex, 4, 2) : ($length == 3 ? str_repeat(substr($hex, 2, 1), 2) : 0));
    return rgbToHsv($rgb['r'], $rgb['g'], $rgb['b']);
}

function hsvToHex($h, $s, $v)
{
    $rgb = hsvToRgb($h, $s, $v);
    return sprintf("%02x%02x%02x", $rgb[0], $rgb[1], $rgb[2]);
}

function logActionPrepare($activity_type, $details = '')
{
    global $logActionPreparedActivity;
    $logActionPreparedActivity = $activity_type;
    global $logActionPreparedDetails;
    $logActionPreparedDetails = $details;
}

function logActionPost()
{
    global $logActionCalled;
    global $logActionPreparedActivity;
    global $logActionPreparedDetails;
    if ($logActionCalled || !isset($logActionPreparedActivity)) {
        return;
    } else {
        logAction($logActionPreparedActivity, $logActionPreparedDetails);
        unset($logActionPreparedActivity);
    }
}

function logAction($action_type, $details = '')
{
    if (!isModuleInstalled('actions_log')) return;
    if (!SQLSelectOne("SHOW TABLES LIKE 'actions_log'")) return;

    global $logActionCalled;

    $logActionCalled = true;

    global $session;
    $rec = array();
    $rec['ADDED'] = date('Y-m-d H:i:s');
    if (isset($session->data['SITE_USERNAME'])) {
        $rec['USER'] = $session->data['SITE_USERNAME'];
    } elseif (preg_match('/^\/admin\.php/', $_SERVER['REQUEST_URI'])) {
        $rec['USER'] = 'Control Panel';
    }
    if (isset($session->data['TERMINAL'])) {
        $rec['TERMINAL'] = $session->data['TERMINAL'];
    } else {
        $rec['TERMINAL'] = '';
    }
    $rec['ACTION_TYPE'] = $action_type;
    $rec['TITLE'] = $details;
    $rec['TITLE'] = mb_substr($rec['TITLE'], 0, 250, 'utf-8');
    $rec['IP'] = $_SERVER['REMOTE_ADDR'];
    SQLInsert('actions_log', $rec);

}

/**
 * Ping host
 * @param mixed $host Host address
 * @return bool
 */
function ping($host)
{
    if (IsWindowsOS())
        exec(sprintf('ping -n 1 %s', escapeshellarg($host)), $res, $rval);
    elseif (substr(php_uname(), 0, 7) === "FreeBSD")
        exec(sprintf('ping -c 1 -t 5 %s', escapeshellarg($host)), $res, $rval);
    else
        exec(sprintf('ping -c 1 -W 5 %s', escapeshellarg($host)), $res, $rval);

    return $rval === 0 && preg_match('/ttl/is', join('', $res));
}

function echonow($msg, $color = '')
{
    DebMes(strip_tags($msg), 'auto_update');
    if ($color == 'red' && class_exists('UpdateConsole', false)) {
        UpdateConsole::instance()->error();
    }
    if ($color) {
        echo '<font color="' . $color . '">';
    }
    echo $msg;
    if ($color) {
        echo '</font>';
    }
    echo str_repeat(' ', 16 * 1024);
    flush();
    ob_flush();
}
