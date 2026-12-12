<?php

Define('ALLOW_RUNNING_WITH_ERRORS', 1);
chdir(dirname(__FILE__) . '/../../');

include_once("./config.php");
include_once("./lib/loader.php");
include_once("./lib/threads.php");

Define('WAIT_FOR_MAIN_CYCLE', 0);
set_time_limit(0);

include_once("./load_settings.php");

$session = new session('prj');
include_once(DIR_MODULES . 'control_access/control_access.class.php');
$access = new control_access();
if (empty($session->data['AUTHORIZED']) || !$access->checkAccess('saverestore')) {
    http_response_code(403);
    exit('Forbidden');
}

include_once(DIR_MODULES . "saverestore/saverestore.class.php");

$sv = new saverestore();

$with_extensions = gr('with_extensions');
$with_backup = gr('with_backup');
$link = gr('link');

header('X-Accel-Buffering: no');
echo "<html>";
echo "<head>";
echo '<link rel="stylesheet" href="/3rdparty/bootstrap/css/bootstrap.min.css" type="text/css"><link rel="stylesheet" href="/css/fontawesome-compat.css" type="text/css"><script type="text/javascript" src="/3rdparty/bootstrap/js/bootstrap.min.js"></script>';
$dark_theme = defined('MJ_THEME') && MJ_THEME == 'dark';
if ($dark_theme) {
    echo '<style>html{color-scheme:dark}font[color="green"]{color:#a8ffbe}font[color="red"]{color:#ff6b6b}</style>';
}
echo "</head>";
echo '<body style="height: auto;overflow: auto;padding: 10px;word-wrap: break-word;overflow-wrap: anywhere;font-family: Consolas, Verdana;background: ' . ($dark_theme ? '#0a0a0a' : '#000080') . ';color: ' . ($dark_theme ? '#3ccf64' : '#c0c0c0') . ';border-radius: 5px;">';
UpdateConsole::instance()->autoScroll(ROOTHTML . 'admin.php?md=panel&action=saverestore');
// Show "Done" on the line of the step it completes
echo '<script>(function (done) {
    new MutationObserver(function (list) {
        list.forEach(function (m) {
            m.addedNodes.forEach(function (n) {
                if (n.nodeName != \'DIV\' || n.textContent.trim() != done) return;
                var p = n.previousSibling;
                while (p && ((p.nodeType == 3 && p.nodeValue.trim() == \'\') || p.nodeType == 8)) p = p.previousSibling;
                if (p && p.nodeName == \'FONT\') p = p.lastElementChild;
                if (!p || p.nodeName != \'DIV\') return;
                p.appendChild(document.createTextNode(\' \' + done));
                n.parentNode.removeChild(n);
            });
        });
    }).observe(document.body, {childList: true});
})(' . json_encode(trim(strip_tags(LANG_UPDATEBACKUP_DONE))) . ');</script>';
register_shutdown_function(array(UpdateConsole::instance(), 'finish'), ROOTHTML . 'admin.php?md=panel&action=saverestore');

$out = array();

if ($backup) {

    logAction('system_backup');
    $res = $sv->dump($out, 1);
    if ($res) {
        echonow('<div><i style="font-size: 7pt;" class="glyphicon glyphicon-chevron-right"></i> ' . LANG_UPDATEBACKUP_DELETE_TEMP_FILES . '</div>');
        removeTree(ROOT . 'cms/saverestore/temp');
        echonow('<div><i style="font-size: 7pt;" class="glyphicon glyphicon-usd"></i> ' . LANG_UPDATEBACKUP_DONE . '</div>');
        echonow('<div><i style="font-size: 7pt;" class="glyphicon glyphicon-usd"></i> ' . LANG_UPDATEBACKUP_BACKUP_DONE . '</div>');
        sleep(1);
        echonow('<div><i style="font-size: 7pt;" class="glyphicon glyphicon-usd"></i> ' . LANG_UPDATEBACKUP_CLOSE_CONSOLE_AUTO . '</div>');
        sleep(1);
        echonow('<div><i style="font-size: 7pt;" class="glyphicon glyphicon-chevron-right"></i> ' . LANG_UPDATEBACKUP_GET_REDIRECT . '</div>');
        sleep(2);
        UpdateConsole::instance()->redirect(ROOTHTML . 'admin.php?md=panel&action=saverestore&ok_msg=' . urlencode(LANG_UPDATEBACKUP_BACKUP_DONE));
    }

} else {

    echonow('<div><i style="font-size: 7pt;" class="glyphicon glyphicon-chevron-right"></i> ' . LANG_LOADING . '</div>');
    $res = $sv->admin($out);
    $res = $sv->getLatest($out, 1, $with_backup, $link);
    if ($res) {
        logAction('system_update');
        global $restore;
        $restore = 'master.tgz';
        $folder = 'majordomo-master';
        $basename = basename($sv->url);
        if ($basename != 'master.tar.gz') {
            $basename = str_replace('.tar.gz', '', $basename);
            $folder = str_replace('master', $basename, $folder);
        }
        $res = $sv->upload($out, 1);
        if ($res) {
            echonow('<div><i style="font-size: 7pt;" class="glyphicon glyphicon-chevron-right"></i> ' . LANG_UPDATEBACKUP_DELETE_TEMP_FILES . '</div>');
            removeTree(ROOT . 'cms/saverestore/temp');
            @unlink(ROOT . "cms/modules_installed/control_modules.installed");
            echonow('<div><i style="font-size: 7pt;" class="glyphicon glyphicon-usd"></i> ' . LANG_UPDATEBACKUP_DONE . '</div>');
            echonow('<div><i style="font-size: 7pt;" class="glyphicon glyphicon-usd"></i> ' . LANG_UPDATEBACKUP_UPDATE_GET_DONE . '</div>');
            if ($with_extensions) {
                echonow('<div><i style="font-size: 7pt;" class="glyphicon glyphicon-chevron-right"></i> ' . LANG_UPDATEBACKUP_GET_REDIRECT_TO_MERKET . '</div>');
                sleep(2);
                UpdateConsole::instance()->redirect(ROOTHTML . 'admin.php?action=market&mode=iframe&mode2=update_all');
            } else {
                echonow('<div><i style="font-size: 7pt;" class="glyphicon glyphicon-chevron-right"></i> ' . LANG_UPDATEBACKUP_REQUEST_REBOOT . '</div>');
                @SaveFile(ROOT . 'reboot', 'updated');
                echonow('<div><i style="font-size: 7pt;" class="glyphicon glyphicon-usd"></i> ' . LANG_UPDATEBACKUP_REBOOT_WELL_DONE . '</div>');
                sleep(2);
                echonow('<div><i style="font-size: 7pt;" class="glyphicon glyphicon-chevron-right"></i> ' . LANG_UPDATEBACKUP_GET_REDIRECT . '</div>');
                sleep(2);
                UpdateConsole::instance()->redirect(ROOTHTML . 'admin.php?md=panel&action=saverestore&ok_msg=' . urlencode(LANG_UPDATEBACKUP_UPDATE_GET_DONE));
            }
        }
    }
}

echo "</body>";
echo "</html>";

