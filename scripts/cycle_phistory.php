<?php

chdir(dirname(__FILE__) . '/../');

include_once("./config.php");
include_once("./lib/loader.php");
include_once("./lib/threads.php");

set_time_limit(0);

include_once("./load_settings.php");
include_once(DIR_MODULES . "control_modules/control_modules.class.php");
$ctl = new control_modules();
setGlobal((str_replace('.php', '', basename(__FILE__))) . 'Run', time(), 1);

//SQLTruncateTable('phistory_queue');

debug_echo("Optimizing phistory");
SQLExec("OPTIMIZE TABLE phistory;");
debug_echo("Done");

$limit = (int)gg('phistory_queue_limit');
if (!$limit) {
    $limit = 200;
}

$checked_time = 0;
setGlobal((str_replace('.php', '', basename(__FILE__))) . 'Run', time(), 1);
$cycleVarName = 'ThisComputer.' . str_replace('.php', '', basename(__FILE__)) . 'Run';

echo date("H:i:s") . " running " . basename(__FILE__) . "\n";

$processed = array();
$processed_cleanup_time = 0;
$last_keep_cleanup = 0;

while (1) {
    if (time() - $checked_time > 5) {
        $checked_time = time();
        setGlobal((str_replace('.php', '', basename(__FILE__))) . 'Run', time(), 1);
        // saveToCache("MJD:$cycleVarName", $checked_time);
    }

    // Periodic retention cleanup for all properties with KEEP_HISTORY > 0,
    // including inactive/offline objects that never push new values to the queue.
    if (time() - $last_keep_cleanup > 24 * 60 * 60) {
        $last_keep_cleanup = time();
        $keep_values = SQLSelect("SELECT v.ID, p.KEEP_HISTORY, p.DATA_TYPE
                                    FROM pvalues v
                              INNER JOIN properties p ON p.ID = v.PROPERTY_ID
                                   WHERE p.KEEP_HISTORY > 0");
        if (is_array($keep_values)) {
            $removed_keep = 0;
            $separate = defined('SEPARATE_HISTORY_STORAGE') && SEPARATE_HISTORY_STORAGE == 1;
            $optimize_min = defined('HISTORY_OPTIMIZE_MIN_ROWS') ? (int)HISTORY_OPTIMIZE_MIN_ROWS : 1000;
            foreach ($keep_values as $kv) {
                setGlobal((str_replace('.php', '', basename(__FILE__))) . 'Run', time(), 1);
                $removed_keep += cleanUpValueHistory((int)$kv['ID'], (int)$kv['KEEP_HISTORY'], (int)$kv['DATA_TYPE'], false);
            }
            if ($removed_keep > 0) {
                if (!$separate && $optimize_min > 0 && $removed_keep >= $optimize_min) {
                    SQLExec("OPTIMIZE TABLE phistory");
                }
                DebMes('Periodic KEEP_HISTORY cleanup removed ' . $removed_keep . ' records', 'phistory');
            }
        }
    }


    /*
    $keep = SQLSelect("SELECT DISTINCT VALUE_ID, KEEP_HISTORY FROM phistory_queue");
    if ($keep[0]['VALUE_ID']) {
        $total = count($keep);
        for ($i = 0; $i < $total; $i++) {
            $keep_rec = $keep[$i];
            if (defined('SEPARATE_HISTORY_STORAGE') && SEPARATE_HISTORY_STORAGE == 1) {
                $table_name = createHistoryTable($keep_rec['VALUE_ID']);
            } else {
                $table_name = 'phistory';
            }
            if ($keep_rec['KEEP_HISTORY'] == 0) continue;
            $start_tm = date('Y-m-d H:i:s',(time()-(int)$keep_rec['KEEP_HISTORY']*24*60*60));
            echo date('Y-m-d H:i:s').' '.("DELETE FROM $table_name WHERE VALUE_ID='" . $keep_rec['VALUE_ID'] . "' AND ADDED<('$start_tm')\n");
            SQLExec("DELETE FROM $table_name WHERE VALUE_ID='" . $keep_rec['VALUE_ID'] . "' AND ADDED<('$start_tm')");
            echo date('Y-m-d H:i:s ')." Done \n";
        }
    }
    */
    $queue_error_status = gg('phistory_queue_problem');

    $tmp = SQLSelectOne("SELECT COUNT(*) as TOTAL FROM phistory_queue;");
    $count_queue = (int)$tmp['TOTAL'];

    if ($count_queue > $limit && !$queue_error_status) {
        sg('phistory_queue_problem', 1);
        $txt = 'Properties history queue is too long (' . $count_queue . ')';
        echo date("H:i:s") . " " . $txt . "\n";
        registerError('phistory_queue', $txt);
    } elseif ($count_queue <= $limit && $queue_error_status) {
        sg('phistory_queue_problem', 0);
    }

    $queue = SQLSelect("SELECT * FROM phistory_queue ORDER BY ID LIMIT " . $limit);
    if (isset($queue[0]['ID'])) {
        if ((time() - $processed_cleanup_time) > 60 * 60) {
            $processed_cleanup_time = time();
            foreach ($processed as $value_id => $processed_time) {
                if ((time() - $processed_time) > 6 * 60 * 60) {
                    unset($processed[$value_id]);
                }
            }
        }

        $total = count($queue);
        for ($i = 0; $i < $total; $i++) {
            $q_rec = $queue[$i];
            $value = $q_rec['VALUE'];
            $old_value = $q_rec['OLD_VALUE'];
            debug_echo("Queue $i / $total");
            SQLExec("DELETE FROM phistory_queue WHERE ID='" . $q_rec['ID'] . "'");
            if (defined('SEPARATE_HISTORY_STORAGE') && SEPARATE_HISTORY_STORAGE == 1) {
                $table_name = 'phistory_value_' . $q_rec['VALUE_ID'];
            } else {
                $table_name = 'phistory';
            }

            if ($value != $old_value || (defined('HISTORY_NO_OPTIMIZE') && HISTORY_NO_OPTIMIZE == 1)) {
                if (!isset($processed[$q_rec['VALUE_ID']])) {
                    $processed[$q_rec['VALUE_ID']] = time();
                    //$processed[$q_rec['VALUE_ID']]=0;
                }
                if ((time() - $processed[$q_rec['VALUE_ID']]) > 4 * 60 * 60) {
                    $v = SQLSelectOne("SELECT PROPERTY_ID FROM pvalues WHERE ID=" . (int)$q_rec['VALUE_ID']);
                    $prop = SQLSelectOne("SELECT * FROM properties WHERE ID=" . (int)$v['PROPERTY_ID']);
                    cleanUpValueHistory($q_rec['VALUE_ID'], $q_rec['KEEP_HISTORY'], $prop['DATA_TYPE']);
                    $processed[$q_rec['VALUE_ID']] = time();
                    debug_echo(" Done ");
                }
                $h = array();
                $h['VALUE_ID'] = $q_rec['VALUE_ID'];
                $h['ADDED'] = $q_rec['ADDED'];
                $h['VALUE'] = $value;
                if (strlen($h['VALUE']) > 255) $h['VALUE'] = substr($h['VALUE'], 0, 255);
                $h['SOURCE'] = $q_rec['SOURCE'];
                debug_echo(" Insert new value " . $h['VALUE_ID'] . " " . $h['ADDED'] . " " . $value);
                $h['ID'] = SQLInsert($table_name, $h);
                debug_echo(" Done ");
            } elseif ($value == $old_value) {

                $tmp_history = SQLSelect("SELECT * FROM $table_name WHERE VALUE_ID='" . $q_rec['VALUE_ID'] . "' ORDER BY ID DESC LIMIT 2");
                $prev_value = $tmp_history[0]['VALUE'] ?? null;
                $prev_prev_value = $tmp_history[1]['VALUE'] ?? null;

                $this_source = $q_rec['SOURCE'];
                $this_source = preg_replace('/\d+/is', 'N', $this_source);

                $prev_source = $tmp_history[0]['SOURCE'] ?? '';
                $prev_source = preg_replace('/\d+/is', 'N', $prev_source);

                if ($this_source == $prev_source &&
                    $prev_value == $prev_prev_value &&
                    !empty($tmp_history[0]['ID'])) {
                    debug_echo(" Update same value " . $q_rec['VALUE_ID']);
                    SQLExec("UPDATE $table_name SET ADDED='" . $q_rec['ADDED'] . "' WHERE ID=" . $tmp_history[0]['ID']);
                    /*
                    $tmp_history[0]['ADDED'] = $q_rec['ADDED'];
                    foreach($tmp_history[0] as $k=>$v) {
                        if ($k=='ID' || $k=='ADDED') continue;
                        unset($tmp_history[0][$k]);
                    }
                    */
                    //SQLUpdate($table_name, $tmp_history[0]);
                    debug_echo(" Done ");
                } else {
                    debug_echo(" Insert same new value " . $q_rec['VALUE_ID']);
                    $h = array();
                    $h['VALUE_ID'] = $q_rec['VALUE_ID'];
                    $h['ADDED'] = $q_rec['ADDED'];
                    $h['VALUE'] = $value;
                    if (strlen($h['VALUE']) > 255) $h['VALUE'] = substr($h['VALUE'], 0, 255);
                    $h['SOURCE'] = $q_rec['SOURCE'];
                    $h['ID'] = SQLInsert($table_name, $h);
                    debug_echo(" Done ");
                }
            }
            // delete old data
        }
        unset($queue, $tmp_history, $h, $q_rec);
    } else
        sleep(1);

    if (isRebootRequired() || isset($_GET['onetime'])) {
        exit;
    }
}

function debug_echo($line)
{
    //echo date('Y-m-d H:i:s').' '.$line."\n";
}

DebMes("Unexpected close of cycle: " . basename(__FILE__));
