<?php
chdir('../');
set_time_limit(0);

/*
       Документация по построению графиков: http://wiki.pchart.net/
       Параметры в адресной строке:
        &p=sensor1.temp - объект.свойство (для op=log можно несколько: &p[]=a.temp&p[]=b.temp)
        &op=value - последнее значение свойства
        &op=values - значения графика в формате JSON
        &op=json - значения и подписи графика в формате JSON
        &op=timed - исходные данные (время и значения) в формате JSON
        &op=debug - отладочный вывод расчёта точек графика
        &op=log - таблица исходных данных, дополнительно:
            &subop=1h|24h|7d|31d - график за период (модуль charts), &chart_type= и &group= передаются в него
            &subop=clear - удалить всю историю, с &id=N - одну запись
            &subop=optimize - удалить подряд идущие повторы значений
            &export=1 - выгрузить историю в текстовый файл
            &page=N - страница таблицы
            &minimal=1 - скрыть кнопки очистки и оптимизации
        &type=8h - период (8h = 8 часов, 8d = 8 дней, 8m = 8 месяцев по 31 дню), по умолчанию 7d
        &end=2014/09/25 - дата конца графика (гггг/мм/дд, до 23:59:59), по умолчанию текущее время
        &start=2014/09/25&interval=3600 - начало графика (гггг/мм/дд) и шаг точек в секундах, вместо &type
        &px=6 - расстояние между точками графика в пикселях
        &approx=avg - аппроксимация точки: avg - среднее, sum - сумма, max - максимум, count - прирост за период (для счётчиков)
        &fil01=0 - число проходов сглаживания, по умолчанию 0 (нет)
        &gcolor=red - цвет графика (red, brown, blue, green, orange), по умолчанию серый или белый в зависимости от фона
        &bg=light - светлый фон, по умолчанию тёмный (или светлый при светлой теме системы)
        &title=Title - заголовок, по умолчанию объект.свойство
        &scale=zero - ось Y от нуля и линия нулевого значения
        &gtype=curve - тип графика: curve - сглаженная линия, bar - столбцы, по умолчанию ломаная линия
        &width=610 - ширина графика в пикселях
        &height=210 - высота графика в пикселях
        &unit=kWh - единица измерения на оси Y, по умолчанию °C, пустое значение - без единицы

       Chart docs: http://wiki.pchart.net/
       URL parameters:
        &p=sensor1.temp - object.property (op=log accepts several: &p[]=a.temp&p[]=b.temp)
        &op=value - last property value
        &op=values - chart values as JSON
        &op=json - chart values and labels as JSON
        &op=timed - raw data (times and values) as JSON
        &op=debug - debug output of chart point calculation
        &op=log - raw data table, plus:
            &subop=1h|24h|7d|31d - chart for the period (charts module), &chart_type= and &group= are passed to it
            &subop=clear - delete the whole history, with &id=N - a single record
            &subop=optimize - delete consecutive duplicate values
            &export=1 - download the history as a text file
            &page=N - table page
            &minimal=1 - hide the clear and optimize buttons
        &type=8h - period (8h = 8 hours, 8d = 8 days, 8m = 8 months of 31 days), default 7d
        &end=2014/09/25 - chart end date (yyyy/mm/dd, up to 23:59:59), default now
        &start=2014/09/25&interval=3600 - chart start date (yyyy/mm/dd) and point step in seconds, instead of &type
        &px=6 - distance between chart points in pixels
        &approx=avg - point approximation: avg - average, sum - sum, max - maximum, count - increase over the period (counters)
        &fil01=0 - number of smoothing passes, default 0 (off)
        &gcolor=red - chart color (red, brown, blue, green, orange), default gray or white depending on background
        &bg=light - light background, default dark (or light with the light system theme)
        &title=Title - title, default object.property
        &scale=zero - Y axis from zero and a zero line
        &gtype=curve - chart type: curve - smooth line, bar - bars, default polyline
        &width=610 - chart width in pixels
        &height=210 - chart height in pixels
        &unit=kWh - Y axis unit, default degrees Celsius, empty value - no unit
*/

$w = 610; //width
$h = 210; //heigh
$right_border = 25;
$bottom_border = 30;
$left_border = 50;
$top_border = 20;
$title_top_offset = $top_border - 3;
$font = dirname(__FILE__) . "/fonts/tahoma.ttf";
$title_fontsize = 10;
$scale_fontsize = 8;
$threshold_fontsize = 6;
$w_delta = 80;
$px_per_point = 6;
$unit = "\u{00B0}C";

$approx = 'avg';
$fil01 = 0;

include_once("./config.php");
include_once("./lib/loader.php");
include_once(DIR_MODULES . "application.class.php");
include_once("./load_settings.php");
include(dirname(__FILE__) . "/class/pDraw.class.php");
include(dirname(__FILE__) . "/class/pImage.class.php");
include(dirname(__FILE__) . "/class/pData.class.php");

// PHP 7 numeric-string semantics (PHP 8 throws TypeError)
if (!function_exists('pchart_num')) {
    function pchart_num($v)
    {
        return is_numeric($v) ? $v : (float)$v;
    }
}

$end = gr('end');
if (preg_match('/(\d+)\/(\d+)\/(\d+)/', $end, $m)) {
    $end_time = mktime(23, 59, 59, $m[2], $m[3], $m[1]);
} else {
    $end_time = time();
}

$op = gr('op');

$width = gr('width','int');
if ($width) $w = $width;

$height = gr('height','int');
if ($height) $h = $height;

$px = gr('px','int');
if ($px) $px_per_point = $px;

if (isset($_REQUEST['unit']) && !is_array($_REQUEST['unit'])) {
    $unit = gr('unit');
}

// Dataset definition   
$DataSet = new pData;

$p = gr('p');
$prop_id = 0;
$obj = null;
if (is_array($p)) {
    $p = $p[0];
}

if ($p != '') {
    if (preg_match('/(.+)\.(.+)/is', $p, $m)) {
        $obj = getObject($m[1]);
        if (is_object($obj)) {
            $prop_id = $obj->getPropertyByName($m[2], $obj->class_id, $obj->id);
        }
    }
}

$property = SQLSelectOne("SELECT * FROM properties WHERE ID=" . (int)$prop_id);
$pvalue = SQLSelectOne("SELECT * FROM pvalues WHERE PROPERTY_ID='" . $prop_id . "' AND OBJECT_ID='" . (is_object($obj) ? $obj->id : 0) . "'");

if (empty($pvalue['ID'])) {
    echo LANG_NO_RECORDS_FOUND;
    exit;
}

if ($op == 'value') {
    echo $pvalue['VALUE'];
    exit;
}

$type = gr('type');
if (!$type) {
    $type = '7d';
}

$group = gr('group');

$total = 0;
if (preg_match('/(\d+)d/', $type, $m)) {
    $total = (int)$m[1];
    $period = round(($total * 24 * 60 * 60) / (($w - $w_delta) / $px_per_point)); // seconds
    $start_time = $end_time - $total * 24 * 60 * 60;

} elseif (preg_match('/(\d+)h/', $type, $m)) {
    $total = (int)$m[1];
    $period = round(($total * 60 * 60) / (($w - $w_delta) / $px_per_point)); // seconds
    $start_time = $end_time - $total * 60 * 60;

} elseif (preg_match('/(\d+)m/', $type, $m)) {
    $total = (int)$m[1];
    $period = round(($total * 31 * 24 * 60 * 60) / (($w - $w_delta) / $px_per_point)); // seconds
    $start_time = $end_time - $total * 31 * 24 * 60 * 60;

} elseif (preg_match('/(\d+)\/(\d+)\/(\d+)/', gr('start'), $m) && gr('interval')) {
    $period = gr('interval','int'); //seconds
    $start_time = mktime(0, 0, 0, $m[2], $m[3], $m[1]);
    $total = 1;
} else {
    $start_time = 0;
}

$thresholds = array();
$AxisBoundaries = null;

if ($total > 0) {
    $px = 0;
    $px_passed = 0;
    $dt = date('Y-m-d', $start_time);

    if (defined('SEPARATE_HISTORY_STORAGE') && SEPARATE_HISTORY_STORAGE == 1) {
        $history_table = createHistoryTable($pvalue['ID']);
    } else {
        $history_table = 'phistory';
    }

    if ($end_time == $start_time) {
        $history = array();
    } else {
        $history = SQLSelect("SELECT ID, VALUE, ADDED, SOURCE FROM $history_table WHERE VALUE_ID='" . $pvalue['ID'] . "' AND ADDED>=('" . date('Y-m-d H:i:s', $start_time) . "') AND ADDED<=('" . date('Y-m-d H:i:s', $end_time) . "')"); // ORDER BY ADDED
        if (!isset($history[0]['ID']) && $op == 'log') {
            $history = SQLSelect("SELECT ID, VALUE, ADDED, SOURCE FROM $history_table WHERE VALUE_ID='" . $pvalue['ID'] . "' ORDER BY ADDED DESC, ID DESC LIMIT 20");
            $history = array_reverse($history);
        }

        if (isset($history[0]['ID'])) {
            $total = count($history);
            for ($i = 0; $i < $total; $i++) {
                $history[$i]['UNX'] = strtotime($history[$i]['ADDED']);
            }
            usort($history, function ($a, $b) {
                if ($a['UNX'] == $b['UNX']) {
                    return ($a['ID'] < $b['ID']) ? -1: 1;
                }
                return ($a['UNX'] < $b['UNX']) ? -1 : 1;
            });
        }
    }

    //echo "test";exit;

    $total_values = count($history);
    if (isset($history[0]['UNX'])) {
        $start_time = $history[0]['UNX'];
    }

    if ($op == 'timed') {
        $tret = array();
        $t_times = array();
        $t_values = array();
        for ($i = 0; $i < $total_values; $i++) {
            $t_times[] = $history[$i]['UNX'];
            $t_values[] = $history[$i]['VALUE'];
        }
        $ret['TIMES'] = $t_times;
        $ret['VALUES'] = $t_values;
        echo json_encode($ret);
        exit;
    }

    $op = gr('op');
    if (gr('op') == 'log') {
        if ($total_values > 0) {
            if (gr('subop') == 'clear') {
                if (!gr('id')) {
                    $values = SQLSelect("SELECT * FROM $history_table WHERE VALUE_ID='" . $pvalue['ID'] . "'");
                    $total = count($values);
                    for ($i = 0; $i < $total; $i++) {
                        if ($property['DATA_TYPE'] == 5) {
                            @unlink(ROOT . 'cms/images/' . $values[$i]['VALUE']);
                        }
                    }
                    SQLExec("DELETE FROM $history_table WHERE VALUE_ID='" . $pvalue['ID'] . "'");
                } else {
                    $value = SQLSelectOne("SELECT * FROM $history_table WHERE VALUE_ID='" . $pvalue['ID'] . "' AND ID='" . gr('id','int') . "'");
                    if ($property['DATA_TYPE'] == 5) {
                        @unlink(ROOT . 'cms/images/' . $value['VALUE']);
                    }
                    SQLExec("DELETE FROM $history_table WHERE VALUE_ID='" . $pvalue['ID'] . "' AND ID='" . (int)($_GET['id'] ?? 0) . "'");
                }
                header('Location:' . str_replace('&subop=clear', '', $_SERVER['REQUEST_URI']));
                exit;
            }
            //OPTIMIZE_LOG
            if (($_GET['subop'] ?? '') == 'optimize') {
                $data = SQLSelect("SELECT * FROM $history_table WHERE VALUE_ID='" . $pvalue['ID'] . "' ORDER BY ADDED DESC, ID DESC");
                $total = count($data);
                $old_value = $data[0]['VALUE'];
                for ($i = 1; $i < $total; $i++) {
                    if ($data[$i]['VALUE'] == $old_value) {
                        SQLExec("DELETE FROM $history_table WHERE ID='" . $data[$i]['ID'] . "'");
                    } else {
                        $old_value = $data[$i]['VALUE'];
                    }
                }
                header('Location:' . str_replace('&subop=optimize', '', $_SERVER['REQUEST_URI']));
                exit;
            }

            if (!empty($_GET['export'])) {
                $data = SQLSelect("SELECT * FROM $history_table WHERE VALUE_ID='" . $pvalue['ID'] . "' ORDER BY ADDED, ID");
                //dprint($data);

                $csv = implode("\t", array('ADDED', 'VALUE', 'SOURCE')) . PHP_EOL;
                foreach ($data as $row) {
                    $csv .= $row['ADDED'] . "\t" . $row['VALUE'] . "\t" . $row['SOURCE'];
                    $csv .= PHP_EOL;
                }

                $filename = 'data_' . date('Y-m-d-H_i_s') . '.txt';
                $now = gmdate("D, d M Y H:i:s");
                // force download
                header("Content-Type: application/force-download");
                header("Content-Type: application/octet-stream");
                header("Content-Type: application/download");
                // disposition / encoding on response body
                header("Content-Disposition: attachment;filename={$filename}");
                header("Content-Transfer-Encoding: binary");
                echo $csv;
                exit;
            }

            echo "<html><head>";
            $roothtml = ROOTHTML;
            $url = str_replace('&end=', '&', $_SERVER['REQUEST_URI']);
            echo <<<FF
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="black"/>
<meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1">
<<<<<<< HEAD
<link href="{$roothtml}css/devices.css?v=26-11-27"  rel="stylesheet" type="text/css"/>
<script type="text/javascript"  src="{$roothtml}3rdparty/jquery/jquery-3.3.1.min.js"></script>
<script type="text/javascript"  src="{$roothtml}3rdparty/jquery/jquery-migrate-3.0.0.min.js"></script>
=======
<link href="{$roothtml}css/devices.css?v=26-11-26"  rel="stylesheet" type="text/css"/>
<script type="text/javascript"  src="{$roothtml}3rdparty/jquery/jquery-3.7.1.min.js"></script>
>>>>>>> d73f46d4 (Обновить jQuery, Bootstrap JS, Select2 и PHPMailer)
<link rel="stylesheet" href="{$roothtml}3rdparty/bootstrap/css/bootstrap.min.css" type="text/css">
<link rel="stylesheet" href="{$roothtml}css/fontawesome-compat.css" type="text/css">
<script type="text/javascript" src="{$roothtml}3rdparty/bootstrap/js/bootstrap.min.js"></script>
<link rel="stylesheet" type="text/css" href="{$roothtml}3rdparty/bootstrap-datetimepicker/bootstrap-datetimepicker.min.css"/>
<script type="text/javascript" src="{$roothtml}3rdparty/moment/moment-2.31.0.min.js"></script>
<script type="text/javascript" src="{$roothtml}3rdparty/bootstrap-datetimepicker/bootstrap-datetimepicker.min.js"></script>
<script type="text/javascript">
 $(document).ready(function() {
    $('.datepicker').datetimepicker({
    format:'YYYY/MM/DD',
    }).on('dp.change',function(e) {
         var formatedValue = e.date.format(e.date._f);
         dateChanged(formatedValue);
     }); 
 });
 function dateChanged(dt) {
     url = "{$url}";
     window.location.href = url + '&end='+encodeURI(dt);
 }
</script>
FF;
            echo "</head><body><div>";

            $_SERVER['REQUEST_URI'] = preg_replace('/&subop=(\w+)/', '', $_SERVER['REQUEST_URI']);
            echo "<div class='row'><div class='col-md-10'><ul class='nav nav-tabs'>";
            echo '<li' . (($_GET['subop'] ?? '') == '' ? ' class="active"' : '') . '><a href="' . $_SERVER['REQUEST_URI'] . '&subop=">H</a></li>';
            echo '<li' . (($_GET['subop'] ?? '') == '1h' ? ' class="active"' : '') . '><a href="' . $_SERVER['REQUEST_URI'] . '&subop=1h">1h</a></li>';
            echo '<li' . (($_GET['subop'] ?? '') == '24h' ? ' class="active"' : '') . '><a href="' . $_SERVER['REQUEST_URI'] . '&subop=24h">24h</a></li>';
            echo '<li' . (($_GET['subop'] ?? '') == '7d' ? ' class="active"' : '') . '><a href="' . $_SERVER['REQUEST_URI'] . '&subop=7d">7d</a></li>';
            echo '<li' . (($_GET['subop'] ?? '') == '31d' ? ' class="active"' : '') . '><a href="' . $_SERVER['REQUEST_URI'] . '&subop=31d">31d</a></li>';
            if (empty($_GET['minimal'])) {
                echo '<li><a href="' . $_SERVER['REQUEST_URI'] . '&subop=clear" onClick="return confirm(\'' . LANG_ARE_YOU_SURE . '\')">' . LANG_CLEAR_ALL . '</a></li>';
                echo '<li><a href="' . $_SERVER['REQUEST_URI'] . '&subop=optimize" onClick="return confirm(\'' . LANG_ARE_YOU_SURE . '\')">' . LANG_OPTIMIZE_LOG . '</a></li>';
            }
            echo "</ul>";
            echo "</div><div class='col-md-2'><form class='form' method='get'>";
            echo '<input type="text" id="end" name="end" value="' . date('Y-m-d', $end_time) . '" class="form-control datepicker">';
            echo "</form></div></div>";

            if (preg_match('/^\d+\w$/', $_GET['subop'] ?? '')) {

                if (file_exists(DIR_MODULES . 'charts/charts.class.php')) {

                    $height = 400;
                    if (!empty($_GET['minimal'])) {
                        $height = 500;
                    }
                    $p_url = '';
                    if (!is_array($_GET['p'])) {
                        $properties = array($_GET['p']);
                    } else {
                        $properties = $_GET['p'];
                        $p_url .= '&height=' . $height;
                    }
                    foreach ($properties as $p) {
                        $p_url .= '&properties[]=' . urlencode($p);
                        if (preg_match('/^(\w+)\.(\w+)$/', $p, $m)) {
                            $object = getObject($m[1]);
                            if ($object->description) {
                                $p_url .= '&legend[]=' . urlencode($object->description . ' (' . $m[2] . ')');
                            } else {
                                $p_url .= '&legend[]=' . urlencode($p);
                            }
                        }
                    }
                    $code = '&nbsp;<iframe allowfullscreen="true" border="0" frameborder="0" src="' . ROOTHTML . 'module/charts.html?id=config&enable_fullscreen=1&period=' . $_GET['subop'] . '&end=' . urlencode($_GET['end'] ?? '') . '&chart_type=' . urlencode(gr('chart_type')) . '&group=' . $group . $p_url . '&theme=grid-light&frameBorder=0" style="height:80% !important" width=100% ></iframe>';//height=' . $height . '
                } else {
                    $code = '&nbsp;<img src="' . ROOTHTML . '3rdparty/jpgraph/?p=' . $p . '&type=' . $_GET['subop'] . '&end=' . urlencode($_GET['end'] ?? '') . '&width=500&"/>';
                }
                echo $code;
                exit;
            }
        }


        $history = array_reverse($history);

        require(ROOT . '3rdparty/Paginator/Paginator.php');
        $page = gr('page','int');
        if (!$page) $page = 1;

        $on_page = 20;
        $start_offset = (($page - 1) * $on_page);
        $url = $_SERVER['REQUEST_URI'];
        $url = preg_replace('/&page=\d+/', '', $url);
        $urlPattern = $url . '&page=(:num)';
        $paginator = new JasonGrimes\Paginator($total_values, $on_page, $page, $urlPattern);

        $history = array_slice($history, $start_offset, $on_page);
        $total_values = count($history);

        echo "<div class='row'><div class='col-md-1'>&nbsp;</div>";
        echo "<div class='col-md-5'>";
        echo $paginator;
        echo "</div>";
        echo "<div class='col-md-5 text-right pagination'>";
        echo "<a href=\"" . $_SERVER['REQUEST_URI'] . "&type=1&export=1\" class='btn btn-default'><i class='glyphicon glyphicon-export'></i> " . LANG_EXPORT . "</a>";
        echo "</div>";
        echo "<div class='col-md-1'>&nbsp;</div></div>";

        echo "<table class='table table-striped'>";
        echo "<thead><tr><th>" . LANG_ADDED . "</th><th>" . LANG_VALUE . "</th><th>Src</th><th>&nbsp;</th></tr></thead>";
        for ($i = 0; $i < $total_values; $i++) {
            echo "<tr><td>";
            echo $history[$i]['ADDED'];
            echo "</td>";
            echo "<td>";
            if ($property['DATA_TYPE'] == 5) {
                echo "<a href='" . ROOTHTML . "cms/images/" . $history[$i]['VALUE'] . "' target='_blank'><img src='" . ROOTHTML . "cms/images/" . $history[$i]['VALUE'] . "' height=100></a>";
            } else {
                echo "<b>" . htmlspecialchars($history[$i]['VALUE']) . "</b>";
            }
            echo "</td>";
            echo "<td>";
            if ($history[$i]['SOURCE']) {
                $src = $history[$i]['SOURCE'];
                $src = str_replace("\n", ' ', $src);
                $src = str_replace('"', '&quot;', $src);
                echo '<input class="form-control" type=text value="' . $src . '"/>';
            }
            echo "</td>";
            echo '<td><a href="' . $_SERVER['REQUEST_URI'] . '&subop=clear&id=' . $history[$i]['ID'] . '" onClick="return confirm(\'' . LANG_ARE_YOU_SURE . '\')" class="btn btn-default btn-sm btn-danger"><i class="glyphicon glyphicon-trash"></i></a></td>';
            echo "</tr>";
        }
        echo "</table>";

        echo "</div></body></html>";
        exit;
    }

    $next_index = 0;
    $last_value = $history[0]['VALUE'] ?? null;

    if (!empty($_GET['approx'])) {
        $approx = $_GET['approx'];
    }

    $index = 0;
    while ($start_time <= $end_time) {
        if ($next_index < $total_values) {
            for ($i = $next_index; $i < $total_values; $i++) {
                $next_index = $i + 1;
                if ($history[$i]['UNX'] >= $start_time || $next_index >= $total_values) {
                    if (!empty($temp_array)) {
                        if ($history[$i]['UNX'] + $period > $start_time && $next_index == $total_values) $temp_array[] = $history[$i]['VALUE']; // last value
                        if ($approx == 'sum') {
                            $value = array_sum(array_map('pchart_num', $temp_array));
                        } elseif ($approx == 'max') {
                            $value = max($temp_array);
                        } elseif ($approx == 'count') {
                            if ($i > 0) $value = round(pchart_num($temp_array[count($temp_array) - 1]) - pchart_num($last_value), 2);
                            else            $value = round(pchart_num($history[1]['VALUE'] ?? $history[0]['VALUE']) - pchart_num($history[0]['VALUE']), 2);
                        } else {
                            $value = round(array_sum(array_map('pchart_num', $temp_array)) / count($temp_array), 2);
                        }
                    } elseif ($approx == 'count') {
                        $value = NULL;
                    } else {
                        $value = $last_value;
                    }
                    if (gr('op') == 'debug') {
                        echo "<tt>Take value = </tt><b>" . $value . "</b><tt> from ";
                        var_export($temp_array ?? null);
                        echo "<tt><br>Period time: " . date('Y-m-d H:i:s', $start_time - $period) . " - " . date('Y-m-d H:i:s', $start_time) . " (" . $period . " sec)</tt><br>";
                        echo "<hr></tt>";
                    }

                    if ($i >= 1 && $i < $total_values - 1) $last_value = $history[$i - 1]['VALUE'];
                    elseif ($i == $total_values - 1) $last_value = $history[$total_values - 1]['VALUE'];
                    else                                                            $last_value = $history[0]['VALUE'];
                    if (($start_time + $period) < $history[$i]['UNX']) {
                        $temp_array = array($last_value);
                        $next_index = $i;
                    } elseif ($start_time > $history[$i]['UNX']) {
                        $temp_array = array($history[$total_values - 1]['VALUE']);
                        $next_index = $i;
                    } else
                        $temp_array = array($history[$i]['VALUE']);
                    break;
                } else {
                    if ($history[$i]['UNX'] < $start_time)
                        $temp_array[] = $history[$i]['VALUE'];
                }
            }
        } else {
            if ($approx == 'count') {
                $value = round(pchart_num($history[$total_values - 1]['VALUE'] ?? null) - pchart_num($last_value), 2);
            } else {
                $value = $history[$total_values - 1]['VALUE'] ?? null;
            }
        }
        if (isset($value)) $values[] = $value;
        if (($_GET['op'] ?? '') == 'debug') {
            $hours[] = date('Y-m-d H:i', $start_time);
        } else {
            if ($px_passed > 30) {
                if (date('Y-m-d', $start_time) != $dt) {
                    $hours[] = date('d/m', $start_time);
                    $dt = date('Y-m-d', $start_time);
                    $thresholds[] = $index;
                } else {
                    $hours[] = date('H:i', $start_time);
                }
                $px_passed = 0;
            } else {
                $hours[] = '';
            }
        }
        $start_time += $period;
        $px += $px_per_point;
        $px_passed += $px_per_point;
        ++$index;
    }

    if (!empty($_GET['fil01'])) $fil01 = $_GET['fil01'];
    if ($fil01 != 0) {
        $all = count($values ?? array());
        for ($z = 0; $z < $fil01; $z++) {
            for ($i = 0; $i < $all - 1; $i++) {
                if (pchart_num($values[$i]) != 0 && pchart_num($values[$i + 1]) != 0) {
                    $values[$i] = (pchart_num($values[$i]) + pchart_num($values[$i + 1])) / 2;
                }
            }
            for ($i = $all - 1; $i >= 0; $i--) {
                if (pchart_num($values[$i]) != 0 && pchart_num($values[$i - 1] ?? null) != 0) {
                    $values[$i] = (pchart_num($values[$i]) + pchart_num($values[$i - 1])) / 2;
                }
            }
        }
    }

    if (($_GET['op'] ?? '') == 'debug') {
        echo "This array in pChart:<br>";
        $all = count($values ?? array());
        for ($i = 0; $i < $all; $i++) {
            echo $hours[$i];
            echo " (+";
            echo $period;
            echo " sec): <b>";
            echo htmlspecialchars($values[$i]) . "</b><br>";
        }
        exit;
    }
    $DataSet->AddPoints($values ?? null, "Serie1");
} else {
    $DataSet->AddPoints(0, "Serie1");
}

if (($_GET['op'] ?? '') == 'values') {
    echo json_encode($values ?? null);
    exit;
}

if (($_GET['op'] ?? '') == 'json') {
    $ret = array();
    $ret['VALUES'] = $values ?? null;
    $ret['TIME'] = $hours;
    echo json_encode($ret);
    exit;
}

$DataSet->setAxisUnit(0, $unit);
$DataSet->addPoints($hours ?? null, "Labels");
$DataSet->setSerieDescription("Labels", LANG_TIME);
$DataSet->setAbscissa("Labels");

if (($_GET['gcolor'] ?? '') == 'red') {
    $ColorPalete = array("R" => 220, "G" => 50, "B" => 50);
} elseif (($_GET['gcolor'] ?? '') == 'brown') {
    $ColorPalete = array("R" => 220, "G" => 140, "B" => 100);
} elseif (($_GET['gcolor'] ?? '') == 'blue') {
    $ColorPalete = array("R" => 100, "G" => 140, "B" => 220);
} elseif (($_GET['gcolor'] ?? '') == 'green') {
    $ColorPalete = array("R" => 69, "G" => 139, "B" => 16);
} elseif (($_GET['gcolor'] ?? '') == 'orange') {
    $ColorPalete = array("R" => 255, "G" => 140, "B" => 0);
} else {
    if (SETTINGS_THEME == 'light' || ($_GET['bg'] ?? '') == 'light') {
        $ColorPalete = array("R" => 150, "G" => 150, "B" => 150);
    } else {
        $ColorPalete = array("R" => 250, "G" => 250, "B" => 250);
    }
}
$DataSet->setPalette("Serie1", $ColorPalete);

// Initialise the graph  
/* Create a pChart object and associate your dataset */
$Test = new pImage($w, $h, $DataSet);
/* Define the boundaries of the graph area */
$Test->setGraphArea($left_border, $top_border, $w - $right_border, $h - $bottom_border);

if (SETTINGS_THEME == 'light' || ($_GET['bg'] ?? '') == 'light') {
    $Settings = array(
        "StartR" => 240,
        "StartG" => 240,
        "StartB" => 240,
        "EndR" => 250,
        "EndG" => 250,
        "EndB" => 250,
        "Alpha" => 100);
} else {
    $Settings = array(
        "StartR" => 132,
        "StartG" => 153,
        "StartB" => 172,
        "EndR" => 82,
        "EndG" => 103,
        "EndB" => 122,
        "Alpha" => 100);
}
$Test->drawGradientArea(0, 0, $w, $h, DIRECTION_VERTICAL, $Settings);

$Settings["StartR"] = $Settings["StartR"] + 40;
$Settings["StartG"] = $Settings["StartG"] + 40;
$Settings["StartB"] = $Settings["StartB"] + 40;
$Settings["EndR"] = $Settings["EndR"] + 40;
$Settings["EndG"] = $Settings["EndG"] + 40;
$Settings["EndB"] = $Settings["EndB"] + 40;
$Test->drawGradientArea($left_border, $top_border, $w - $right_border, $h - $bottom_border, DIRECTION_VERTICAL, $Settings);

/* Draw the scale, keep everything automatic */
if (($_GET['scale'] ?? '') == 'zero') {
    if (!empty($values) && min($values) >= 0) $AxisBoundaries = array(0 => array("Min" => 0, "Max" => max($values)));
    elseif (!empty($values) && max($values) <= 0) $AxisBoundaries = array(0 => array("Min" => min($values), "Max" => 0));
    elseif (!empty($values))                        $AxisBoundaries = array(0 => array("Min" => min($values), "Max" => max($values)));
    $scale = SCALE_MODE_MANUAL;
    //$scale=SCALE_MODE_START0;
} else {
    $scale = SCALE_MODE_FLOATING;
}

if (SETTINGS_THEME == 'light' || ($_GET['bg'] ?? '') == 'light') {
    $scaleSettings = array(
        "Mode" => $scale,
        "ManualScale" => $AxisBoundaries,
        "DrawXLines" => FALSE,
        "DrawYLines" => FALSE,

        "AxisR" => 100,
        "AxisG" => 100,
        "AxisB" => 100,

        "TickR" => 100,
        "TickG" => 100,
        "TickB" => 100,
        "InnerTickWidth" => 0,
        "OuterTickWidth" => 5,
        "LabelSkip" => 0,
        "GridTicks" => 1,
        "ScaleSpacing" => 100,
        "XMargin" => 0,
        "YMargin" => 0,
        "Floating" => TRUE,
        "GridR" => 200,
        "GridG" => 200,
        "GridB" => 200,
        "DrawSubTicks" => FALSE,
        "CycleBackground" => TRUE);
    $ThresholdSettings = array(
        "Alpha" => 50,
        "Ticks" => 0,
        "R" => 150,
        "G" => 150,
        "B" => 150,
        "CaptionR" => 90,
        "CaptionG" => 90,
        "CaptionB" => 90,
        "WriteCaption" => TRUE,
        "DrawBox" => FALSE,
        "CaptionOffset" => -18,
        "NoMargin" => TRUE,
        "Border" => FALSE,
        "CaptionAlign" => CAPTION_RIGHT_BOTTOM);
    /* Choose a nice font */
    $Test->setFontProperties(array("FontName" => $font, "R" => 100, "G" => 100, "B" => 100, "FontSize" => $scale_fontsize));
} else {
    $scaleSettings = array(
        "Mode" => $scale,
        "ManualScale" => $AxisBoundaries,
        "DrawXLines" => FALSE,
        "DrawYLines" => FALSE,

        "AxisR" => 240,
        "AxisG" => 240,
        "AxisB" => 240,

        "TickR" => 240,
        "TickG" => 240,
        "TickB" => 240,
        "InnerTickWidth" => 0,
        "OuterTickWidth" => 5,
        "LabelSkip" => 0,
        "GridTicks" => 1,
        "ScaleSpacing" => 100,
        "XMargin" => 0,
        "YMargin" => 0,
        "Floating" => TRUE,
        "GridR" => 200,
        "GridG" => 200,
        "GridB" => 200,
        "DrawSubTicks" => FALSE,
        "CycleBackground" => TRUE);
    $ThresholdSettings = array(
        "Alpha" => 50,
        "Ticks" => 0,
        "R" => 230,
        "G" => 230,
        "B" => 230,
        "CaptionR" => 230,
        "CaptionG" => 230,
        "CaptionB" => 230,
        "WriteCaption" => TRUE,
        "DrawBox" => FALSE,
        "CaptionOffset" => -18,
        "NoMargin" => TRUE,
        "Border" => FALSE,
        "CaptionAlign" => CAPTION_RIGHT_BOTTOM);
    /* Choose a nice font */
    $Test->setFontProperties(array("FontName" => $font, "R" => 240, "G" => 240, "B" => 240, "FontSize" => $scale_fontsize));
}

$Test->drawScale($scaleSettings);
$Test->setFontProperties(array("FontName" => $font, "FontSize" => $threshold_fontsize));
$drawThreshold = $ThresholdSettings;
$drawThreshold["Alpha"] = 10;
$index = 0;
$Alpha = $drawThreshold["Alpha"];
while ($index < sizeof($thresholds)) {
    if ($index == 0) {
        $Test->drawXThresholdArea(0, $thresholds[$index], $drawThreshold);
    } elseif ($index % 2 == 1) {
        if ($index + 1 >= sizeof($thresholds)) {
            $Test->drawXThresholdArea($thresholds[$index], sizeof($hours), $drawThreshold);
        } else {
            $Test->drawXThresholdArea($thresholds[$index], $thresholds[$index + 1], $drawThreshold);
        }
    }
    ++$index;
}
$drawThreshold["Alpha"] = $Alpha;
$Test->drawThreshold(!empty($values) ? round(max($values), 1) : 0, $ThresholdSettings);
$Test->drawThreshold(!empty($values) ? round(min($values), 1) : 0, $ThresholdSettings);
$Test->drawThreshold(!empty($values) ? round(array_sum($values) / sizeof($values), 1) : 0, $ThresholdSettings);

if (($_GET['scale'] ?? '') == 'zero') {
    $temp = $ThresholdSettings["WriteCaption"];
    $ThresholdSettings["WriteCaption"] = FALSE;
    $Test->drawThreshold(0, $ThresholdSettings);
    $ThresholdSettings["WriteCaption"] = $temp;
}

if (isset($_GET['title'])) {
    $_GET['title'] = strip_tags($_GET['title']);
}

if (SETTINGS_THEME == 'light' || ($_GET['bg'] ?? '') == 'light') {
    if (!empty($_GET['title'])) {
        $Test->drawText($left_border, $title_top_offset, $_GET['title'], array("FontSize" => $title_fontsize, "R" => 55, "G" => 55, "B" => 55, "Align" => TEXT_ALIGN_BOTTOMLEFT));
    } else {
        $Test->drawText($left_border, $title_top_offset, $p, array("FontSize" => $title_fontsize, "R" => 55, "G" => 55, "B" => 55, "Align" => TEXT_ALIGN_BOTTOMLEFT));
    }
} else {
    if (!empty($_GET['title'])) {
        $Test->drawText($left_border, $title_top_offset, $_GET['title'], array("FontSize" => $title_fontsize, "R" => 250, "G" => 250, "B" => 250, "Align" => TEXT_ALIGN_BOTTOMLEFT));
    } else {
        $Test->drawText($left_border, $title_top_offset, $p, array("FontSize" => $title_fontsize, "R" => 250, "G" => 250, "B" => 250, "Align" => TEXT_ALIGN_BOTTOMLEFT));
    }
}

if (($_GET['gtype'] ?? '') == 'curve') {
    $Test->drawSplineChart(array(
        "DisplayValues" => FALSE,
        "BreakVoid" => FALSE,
        "VoidTicks" => 0,
        "DisplayColor" => DISPLAY_AUTO));
    $Test->drawAreaChart(array("AroundZero" => FALSE));
} elseif (($_GET['gtype'] ?? '') == 'bar') { // bar chart
    $Test->setShadow(TRUE, array("X" => 1, "Y" => 1, "R" => 0, "G" => 0, "B" => 0, "Alpha" => 10));
    $Test->drawBarChart(array(
        "DisplayValues" => FALSE,
        "Interleave" => 0.2,
        "Gradient" => TRUE,
        "DisplayColor" => DISPLAY_AUTO,
        "Rounded" => FALSE,
        "AroundZero" => TRUE,
        "Surrounding" => 0));
} else {
    $Test->drawLineChart(array(
        "DisplayValues" => FALSE,
        "BreakVoid" => FALSE,
        "VoidTicks" => 0,
        "DisplayColor" => DISPLAY_AUTO));
    $Test->drawAreaChart(array("AroundZero" => TRUE));
}

/* Render the picture (choose the best way) */
$path_to_file = './cms/cached/' . md5($_SERVER['REQUEST_URI']) . '.png';
$Test->autoOutput($path_to_file); // outputs the image itself

if (file_exists($path_to_file)) {
    Header("Content-type:image/png");
    $fsize = filesize($path_to_file);
    header("Content-Length:" . (string)$fsize);
    $buff_length = 200 * 1024;
    if ($buff_length > $fsize) {
        $buff_length = $fsize;
    }
    if ($buff_length > 0) {
        $fd = fopen($path_to_file, 'rb');
        if ($fd) {
            while (!feof($fd)) {
                print fread($fd, $buff_length);
            }
            fclose($fd);
        }
    }
}
