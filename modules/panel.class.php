<?php
/*
* @version 0.1 (auto-set)
*/

/**
 * @author Serge Dzheigalo <jey@unit.local>
 * @package project
 */
class panel extends module
{

    var $action;
    var $print;
    var $ajax;

// --------------------------------------------------------------------
    function __construct()
    {
        $this->name = "panel";
    }

// --------------------------------------------------------------------
    function saveParams($data = 1)
    {
        $data = array();
        $data["action"] = $this->action;
        $data["print"] = $this->print;
        return parent::saveParams($data);
    }

// --------------------------------------------------------------------
    function getParams()
    {
        global $action;
        $this->action = $action;
    }

// --------------------------------------------------------------------
    function run()
    {
        global $session;
        if (!empty($session->data['FORCE_PASSWORD_CHANGE']) && $this->action != 'control_access') {
            $selfId = (int)(isset($session->data['USER_ID']) ? $session->data['USER_ID'] : 0);
            $this->redirect(ROOTHTML . 'admin.php?action=control_access&mode=edit&id=' . $selfId);
            exit;
        }
        Define('ALTERNATIVE_TEMPLATES', 'templates_alt');

        if (isset($_COOKIE['theme'])) {
            $out['PANEL_THEME'] = $_COOKIE['theme'];
        } else {
            $out['PANEL_THEME'] = 'light';
        }

        if (gr('toggleLeftPanel')) {
            if (gg('HideLeftPanelAdmin')) {
                sg('HideLeftPanelAdmin', 0);
            } else {
                sg('HideLeftPanelAdmin', 1);
            }

            $uri = str_replace('toggleLeftPanel=1', '', $_SERVER['REQUEST_URI']);
            $this->redirect($uri);
        }
        $out['HIDE_LEFT_PANEL'] = gg('HideLeftPanelAdmin');

        global $action;
        $out['TAB'] = gr('tab');

        if (defined('NO_DATABASE_CONNECTION')) {
            if (!$action) $action = 'saverestore';
            $this->print = 1;
        }

        if (!$this->action && $action) {
            $this->action = $action;
        }

        if ($this->action) {
            $out['TITLE'] = $this->action . ' (' . LANG_CONTROL_PANEL . ')';
            //Узнаем название модуля
            $result = SQLSelectOne("SELECT * FROM `project_modules` WHERE NAME = '" . DBSafe($this->action) . "'");
            if ($result) {
                $out['NAV_MODULE_NAME'] = $result["TITLE"];
                $out['NAV_MODULE_CAT'] = $result["CATEGORY"];
                $out['TITLE'] = $result["TITLE"] . ' | ' . $result["CATEGORY"] . ' | ' . LANG_CONTROL_PANEL;
            }
            if (defined('PROJECT_TITLE') && PROJECT_TITLE != 'MajordomoSL') {
                $out['TITLE'] = PROJECT_TITLE . ' | ' . $out['TITLE'];
            }
        } else {
            $out['TITLE'] = PROJECT_TITLE . ' - ' . LANG_CONTROL_PANEL;
        }

        $out['SETTINGS_SITE_LANGUAGE'] = SETTINGS_SITE_LANGUAGE;

        if (!isset($session->data['SITE_USERNAME'])) {
            $users = SQLSelect("SELECT * FROM users ORDER BY NAME");
            $total = count($users);

            if ($total == 1) {
                $session->data['SITE_USERNAME'] = $users[0]['USERNAME'];
                $session->data['SITE_USER_ID'] = $users[0]['ID'];
            } else {
                $hostUser = null;
                $defaultUser = null;
                for ($i = 0; $i < $total; $i++) {
                    if ($users[$i]['HOST'] && $users[$i]['HOST'] == $_SERVER['REMOTE_ADDR']) {
                        $hostUser = $users[$i];
                        break;
                    }
                    if ($users[$i]['IS_DEFAULT'] && $defaultUser === null) {
                        $defaultUser = $users[$i];
                    }
                }
                $selectedUser = $hostUser ? $hostUser : $defaultUser;
                if ($selectedUser) {
                    $session->data['SITE_USERNAME'] = $selectedUser['USERNAME'];
                    $session->data['SITE_USER_ID'] = $selectedUser['ID'];
                }
            }
        }


        if (!isset($session->data["AUTHORIZED"]) && isset($session->data['SITE_USERNAME'])) {
            $user = SQLSelectOne("SELECT * FROM users WHERE USERNAME LIKE '" . DBSafe($session->data['SITE_USERNAME']) . "'");
            if ($user['IS_ADMIN']) {
                $user = SQLSelectOne("SELECT * FROM admin_users WHERE LOGIN='admin'");
                $session->data['USER_NAME'] = $user['LOGIN'];
                $session->data['USER_LEVEL'] = $user['PRIVATE'];
                $session->data['USER_ID'] = $user['ID'];
                $session->data["AUTHORIZED"] = 1;
                logAction('control_panel_enter', $session->data['USER_NAME']);
            }
        }

        if (isset($session->data["AUTHORIZED"]) || defined('NO_DATABASE_CONNECTION')) {
            $this->authorized = 1;
        } else {
            $tmp = SQLSelectOne("SELECT ID FROM users WHERE IS_ADMIN=1");
            if ($tmp['ID']) {
                redirect("/");
                exit;
            }
        }

        global $ajax_panel;
        if ($ajax_panel) {
            if (!$this->authorized) {
                header('HTTP/1.0 403 Forbidden');
                echo 'Authentication required';
                exit;
            }
            include_once(DIR_MODULES . 'inc_panel_ajax.php');
        }

        if ($this->print || (isset($_GET['print']) && $_GET['print'])) {
            $this->print = 1;
            $out['PRINT'] = 1;
        }

        $out["TODAY"] = date('l, F d, Y');
        $out["AUTHORIZED"] = $this->authorized;

        if ($this->authorized) {

            include_once(DIR_MODULES . "control_access/control_access.class.php");
            $acc = new control_access();
            if (!$acc->checkAccess($this->action, 1)) {
                $this->redirect("?");
            }

            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                clearCache(0);
            }

            $sqlQuery = "SELECT *
                  FROM project_modules
                 WHERE (`HIDDEN`='0' OR NAME='control_modules')
                 ORDER BY FIELD(CATEGORY, '<#LANG_SECTION_OBJECTS#>', '<#LANG_SECTION_DEVICES#>', '<#LANG_SECTION_APPLICATIONS#>',
                                '<#LANG_SECTION_SETTINGS#>', '<#LANG_SECTION_SYSTEM#>'),
                          FIELD(`NAME`,'classes','devices','settings','system_errors','xray','connect','saverestore','market') DESC,
                          `PRIORITY`, `TITLE`";

            $modules = SQLSelect($sqlQuery);
            $old_cat = 'some_never_should_be_category_name';
            $modulesCnt = count($modules);

            $notifications = array();
            if (SQLTableExists('module_notifications')) {
                $getNotifications = SQLSelect("select * from module_notifications WHERE IS_READ = 0 ORDER BY ADDED DESC");
                foreach ($getNotifications as $notification) {
                    $notifications[$notification['MODULE_NAME']][] = $notification;
                }
            }

            $last_allow = 0;
            for ($i = 0; $i < $modulesCnt; $i++) {
                if ($modules[$i]['NAME'] == $this->action) {
                    $modules[$i]['SELECTED'] = 1;
                }
                $modules[$i]['CATEGORY_ID'] = substr(md5($modules[$i]['CATEGORY']), 0, 4);
                if ($modules[$i]['CATEGORY'] != $old_cat) {
                    $modules[$i]['NEW_CATEGORY'] = 1;
                    $old_cat = $modules[$i]['CATEGORY'];
                    if ($i > 0) {
                        $modules[$i - 1]['LAST_IN_CATEGORY'] = 1;
                    }
                }

                if (!$acc->checkAccess($modules[$i]['NAME'])) {
                    $modules[$i]['DENIED'] = 1;
                } else {
                    $last_allow = $i;
                }

                if (isset($notifications[$modules[$i]["NAME"]])) {
                    $modules[$i]["NOTIFICATIONS"] = $notifications[$modules[$i]["NAME"]];
                    $modules[$i]["NOTIFICATIONS_COUNT"] = count($modules[$i]["NOTIFICATIONS"]);
                    $modules[$i]["NOTIFICATIONS_TYPE"] = $modules[$i]["NOTIFICATIONS"][0]['TYPE'];
                } else {
                    $modules[$i]["NOTIFICATIONS_COUNT"] = 0;
                }

                if (file_exists(ROOT . 'img/modules/' . $modules[$i]['NAME'] . '.png')) {
                    $modules[$i]['ICON_SM'] = ROOTHTML . 'img/modules/' . $modules[$i]['NAME'] . '.png';
                } else {
                    $modules[$i]['ICON_SM'] = ROOTHTML . 'img/modules/default.png';
                }
                if ($modules[$i]['NAME'] == 'devices') {
                    $links = array();
                    $devices = SQLSelect("SELECT devices.LOCATION_ID, locations.TITLE, COUNT(devices.ID) as TOTAL FROM devices LEFT JOIN locations ON devices.LOCATION_ID=locations.ID WHERE locations.ID>0 GROUP BY devices.LOCATION_ID ORDER BY locations.TITLE");
                    if (is_array($devices)) {
                        $links[] = array('TITLE' => LANG_ALL, 'LINK' => ROOTHTML . 'admin.php?action=' . $modules[$i]['NAME']);
                        foreach ($devices as $device) {
                            $links[] = array('TITLE' => processTitle($device['TITLE']) . ' (' . $device['TOTAL'] . ')', 'LINK' => ROOTHTML . 'admin.php?action=' . $modules[$i]['NAME'] . '&location_id=' . $device['LOCATION_ID']);
                        }
                    }

                    $devices = SQLSelect("SELECT devices.TYPE, COUNT(devices.ID) as TOTAL FROM devices GROUP BY devices.TYPE ORDER BY devices.TYPE");
                    $totall = count($devices);
                    if ($totall) {
                        $links[] = array('DIVIDER' => 1);
                        require DIR_MODULES . 'devices/devices_structure.inc.php';

                        foreach ($devices as &$device) {
                            if (!isset($this->device_types[$device['TYPE']])) {
                                $device['TITLE'] = '';
                            } else {
                                $device['TITLE'] = processTitle($this->device_types[$device['TYPE']]['TITLE']);
                            }
                        }
                        usort($devices, function ($a, $b) {
                            return strcmp($a["TITLE"], $b["TITLE"]);
                        });

                        for ($il = 0; $il < $totall; $il++) {
                            $links[] = array('TITLE' => $devices[$il]['TITLE'] . ' (' . $devices[$il]['TOTAL'] . ')', 'LINK' => ROOTHTML . 'admin.php?action=' . $modules[$i]['NAME'] . '&type=' . $devices[$il]['TYPE']);
                        }
                    }
                    if (isset($links[0])) {
                        $modules[$i]['LINKS'] = $links;
                    }
                }
            }
            if ($modulesCnt > 0) {
                $modules[$modulesCnt - 1]['LAST_IN_CATEGORY'] = 1;
            }
            $out["SUB_MODULES"] = $modules;
        }

        if ($this->action && isset($notifications[$this->action])) {
            $total = count($notifications[$this->action]);
            for ($i = 0; $i < $total; $i++) {
                $notifications[$this->action][$i]['ADDED'] = date('d.m.Y H:i:s', strtotime($notifications[$this->action][$i]['ADDED']));
                if ($notifications[$this->action][$i]['TYPE'] == 'default') {
                    $notifications[$this->action][$i]['TYPE'] = 'info';
                }

            }
            $out['MODULE_NOTIFICATIONS'] = $notifications[$this->action];
        }

        if (is_dir(DIR_MODULES . 'app_tdwiki')) {
            $out['APP_TDWIKI_INSTALLED'] = 1;
        }
        if (is_dir(DIR_MODULES . 'optimizer')) {
            $out['OPTIMIZER_INSTALLED'] = 1;
        }

        $out["ACTION"] = $this->action;
        if (!isset($out['TITLE'])) {
            $out['TITLE'] = LANG_CONTROL_PANEL;
        }

        global $system_errors_detected;
        if (isset($system_errors_detected) && is_array($system_errors_detected)) {
            $out['RUNNING_WITH_ERRORS'] = 1;
            foreach ($system_errors_detected as $body) {
                $out['SYSTEM_ERRORS'][] = array('BODY' => $body);
            }
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $params = $_POST;
            $post_details = "";
            foreach($params as $k=>$v) {
                if (is_array($v)) {
                    $v = json_encode($v, JSON_UNESCAPED_UNICODE);
                }
                $post_details.=$k.': '.htmlspecialchars((string)$v)."\n ";
            }
            logActionPrepare($this->action, $post_details);
        }
        $this->data = $out;
        $p = new parser(DIR_TEMPLATES . $this->name . ".html", $this->data, $this);
        logActionPost();

        return $p->result;

    }

// --------------------------------------------------------------------
}
