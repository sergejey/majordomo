<?php
/**
 * Output helper for the update consoles (system update and market):
 * step progress, keepalive output, error tracking and redirects.
 */
class UpdateConsole
{
    private static $instance = null;
    private $step = 0;
    private $time = 0;
    private $shown = '';
    private $errors = 0;
    private $redirected = false;

    public static function instance()
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    // Starts the progress output of a new step
    public function start()
    {
        $this->step++;
        $this->time = 0;
        $this->shown = '';
    }

    // Keeps the connection alive and shows $text at the end of the current step line, adding a dot while it does not change
    public function progress($text = '', $force = false)
    {
        if (!$this->step) {
            $this->start();
        }
        if (!$force && time() - $this->time < 2) {
            return;
        }
        $this->time = time();
        $value = '';
        $append = false;
        if ($text != '' && $text != $this->shown) {
            $this->shown = $text;
            $value = ' ' . $text . ($force ? ' ' : '');
        } elseif (!$force) {
            $value = '.';
            $append = true;
        }
        if ($value != '') {
            echo '<script>(function (s, id, text, append) { var e = document.getElementById(id); if (!e) { e = document.createElement(\'span\'); e.id = id; e.style.marginRight = \'0.5em\'; var p = s.previousElementSibling; while (p && p.nodeName == \'SCRIPT\') p = p.previousElementSibling; if (p && p.nodeName == \'FONT\') p = p.lastElementChild; if (p && p.nodeName == \'DIV\') p.appendChild(e); else s.parentNode.insertBefore(e, s); } e.textContent = append ? e.textContent + text : text; s.parentNode.removeChild(s); })(document.currentScript, ' . json_encode('mj-progress-' . $this->step) . ', ' . json_encode($value) . ', ' . ($append ? 'true' : 'false') . ');</script>';
        }
        echo '<!--' . str_repeat(' ', 16 * 1024) . '-->';
        $this->flush();
    }

    public function percent($done, $total, $final = false)
    {
        if ($total <= 0) {
            $this->progress('', $final);
            return;
        }
        $percent = $final ? 100 : min(99, (int)floor($done * 100 / $total));
        $this->progress($percent . '%', $final);
    }

    public function download($total, $now, $final = false)
    {
        if ($total > 0) {
            $this->percent($now, $total, $final);
            return;
        }
        if ($now >= 1048576) {
            $text = sprintf('%.1f MB', $now / 1048576);
        } elseif ($now > 0) {
            $text = ceil($now / 1024) . ' KB';
        } else {
            $text = '';
        }
        $this->progress($text, $final);
    }

    // Progress callback for UpdateConsole::exec()
    public function execCallback()
    {
        $this->start();
        return array($this, 'percent');
    }

    // Progress callback for copyTree(): counts the files to copy first
    public function copyCallback($dirs, $root_patterns = 0)
    {
        $total = 0;
        foreach ((array)$dirs as $dir) {
            $total += self::countFiles($dir);
        }
        if (is_array($root_patterns)) {
            $total += self::countFiles(ROOT, $root_patterns, false);
        }
        $this->start();
        $done = 0;
        $console = $this;
        return function ($final = false) use ($console, $total, &$done) {
            if (!$final) {
                $done++;
            }
            $console->percent($done, $total, $final);
        };
    }

    public function error()
    {
        $this->errors++;
    }

    // Keeps the console scrolled to the bottom unless the user has scrolled up.
    // Shows a blinking cursor while output arrives, the idle time when it stops for 30 s
    // and an error (with a close link) when the output ends without finish() or redirect()
    public function autoScroll($close_url = '')
    {
        $js = <<<'JS'
<style>body.mj-live::after{content:"\258C";animation:mj-blink 1s steps(1) infinite}body.mj-idle::after{content:"\258C\00A0\23F3\00A0" attr(data-idle);opacity:.6}@keyframes mj-blink{50%{opacity:0}}</style>
<script>(function (noData, error, close) {
    var b = document.body, stick = true, last = Date.now();
    b.classList.add('mj-live');
    window.addEventListener('scroll', function () { stick = window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 30; });
    new MutationObserver(function () {
        last = Date.now();
        if (b.classList.contains('mj-idle')) { b.classList.remove('mj-idle'); b.classList.add('mj-live'); }
        if (stick) window.scrollTo(0, document.documentElement.scrollHeight);
    }).observe(b, {childList: true, subtree: true, characterData: true});
    var timer = setInterval(function () {
        var s = Math.floor((Date.now() - last) / 1000);
        if (s < 30) return;
        b.setAttribute('data-idle', noData + ' ' + Math.floor(s / 60) + ':' + ('0' + s % 60).slice(-2));
        b.classList.remove('mj-live');
        b.classList.add('mj-idle');
    }, 1000);
    window.addEventListener('load', function () {
        clearInterval(timer);
        b.classList.remove('mj-live', 'mj-idle');
        if (window.mjDone) return;
        window.parent.onbeforeunload = null;
        var d = document.createElement('div');
        d.innerHTML = '<font color="red">\u2716 ' + error + '</font>' + close;
        b.appendChild(d);
    });
})(%NO_DATA%, %ERROR%, %CLOSE%);</script>
JS;
        echo strtr($js, array(
            '%NO_DATA%' => json_encode(defined('LANG_NO_DATA') ? LANG_NO_DATA : 'No data'),
            '%ERROR%' => json_encode(htmlspecialchars(defined('LANG_ERROR') ? LANG_ERROR : 'Error')),
            '%CLOSE%' => json_encode($close_url != '' ? $this->closeButton($close_url) : ''),
        ));
    }

    // Redirects the top window unless errors were shown
    public function redirect($url)
    {
        global $system_errors_detected;
        if (!empty($system_errors_detected)) {
            foreach ($system_errors_detected as $error) {
                echonow('<div>' . htmlspecialchars(strip_tags(str_replace(array('<br>', '<br/>', '<br />'), ' ', $error))) . '</div>', 'red');
            }
            $system_errors_detected = array();
        }
        if ($this->errors) {
            return false;
        }
        $this->redirected = true;
        echo '<script>window.mjDone = true; window.parent.onbeforeunload = null; window.top.location.href = ' . json_encode($url) . ';</script>';
        $this->flush();
        return true;
    }

    // Lets the user leave a console that finished without a redirect
    public function finish($url)
    {
        if ($this->redirected) {
            return;
        }
        echo '<script>window.mjDone = true; window.parent.onbeforeunload = null;</script>';
        echo $this->closeButton($url);
        $this->flush();
    }

    private function closeButton($url)
    {
        return '<div style="margin-top: 10px;"><a href="' . htmlspecialchars($url) . '" target="_top" class="btn btn-sm" style="color: inherit; background: transparent; border: 1px solid currentColor; text-decoration: none;">' . (defined('LANG_CLOSE') ? LANG_CLOSE : 'Close') . '</a></div>';
    }

    // Counts files (and optionally directories) of a tree
    public static function countFiles($dir, $patterns = 0, $recursive = true, $with_dirs = false)
    {
        $total = 0;
        if (!is_dir($dir) || !($dh = @opendir($dir))) {
            return 0;
        }
        while (($file = readdir($dh)) !== false) {
            if ($file == '.' || $file == '..') {
                continue;
            }
            $path = $dir . DIRECTORY_SEPARATOR . $file;
            if (is_dir($path)) {
                if ($recursive) {
                    $total += self::countFiles($path, $patterns, true, $with_dirs) + ($with_dirs ? 1 : 0);
                }
                continue;
            }
            if (is_array($patterns)) {
                $match = false;
                foreach ($patterns as $pattern) {
                    if (preg_match('/' . $pattern . '/is', $file)) {
                        $match = true;
                        break;
                    }
                }
                if (!$match) {
                    continue;
                }
            }
            $total++;
        }
        closedir($dh);
        return $total;
    }

    // exec() replacement that reports progress ($done, $total, $final) while the command runs
    public static function exec($cmd, &$output, &$result_code, $progress = null, $options = array())
    {
        if (!is_callable($progress) || !function_exists('proc_open')) {
            if (!empty($options['discard_output'])) {
                return exec($cmd);
            }
            return exec($cmd, $output, $result_code);
        }
        $run = $cmd;
        $in = false;
        $size = 0;
        if (!empty($options['stdin_file']) && !empty($options['stdin_cmd']) && is_file($options['stdin_file'])) {
            $in = @fopen($options['stdin_file'], 'rb');
            if ($in) {
                $size = (int)filesize($options['stdin_file']);
                $run = $options['stdin_cmd'];
            }
        }
        $spec = array(1 => array('pipe', 'w'));
        if ($in) {
            $spec[0] = array('pipe', 'r');
        }
        $proc = proc_open($run, $spec, $pipes);
        if (!is_resource($proc)) {
            if ($in) {
                fclose($in);
            }
            return exec($cmd, $output, $result_code);
        }
        stream_set_blocking($pipes[1], false);
        if ($in) {
            stream_set_blocking($pipes[0], false);
        }
        $keep = empty($options['discard_output']);
        $total_lines = isset($options['lines']) ? (int)$options['lines'] : 0;
        $buffer = '';
        $lines = 0;
        $fed = 0;
        $chunk = '';
        $result_code = -1;
        while (true) {
            $data = (string)stream_get_contents($pipes[1]);
            if ($data !== '') {
                $lines += substr_count($data, "\n");
                $buffer = $keep ? $buffer . $data : substr($buffer . $data, -4096);
            }
            if ($in) {
                if ($chunk === '' && !feof($in)) {
                    $chunk = (string)fread($in, 65536);
                }
                $n = 0;
                if ($chunk !== '') {
                    $n = @fwrite($pipes[0], $chunk);
                    if ($n === false) {
                        $chunk = '';
                        fseek($in, 0, SEEK_END);
                    } else {
                        $fed += $n;
                        $chunk = (string)substr($chunk, $n);
                    }
                }
                if ($chunk === '' && ($n === false || feof($in))) {
                    fclose($pipes[0]);
                    fclose($in);
                    $in = false;
                }
            }
            $status = proc_get_status($proc);
            if (!$status['running']) {
                $data = (string)stream_get_contents($pipes[1]);
                $lines += substr_count($data, "\n");
                $buffer = $keep ? $buffer . $data : substr($buffer . $data, -4096);
                $result_code = $status['exitcode'];
                break;
            }
            if ($size > 0) {
                call_user_func($progress, $fed, $size, false);
            } elseif ($total_lines > 0) {
                call_user_func($progress, $lines, $total_lines, false);
            } else {
                call_user_func($progress, 0, 0, false);
            }
            $read = array($pipes[1]);
            $write = $in ? array($pipes[0]) : null;
            $except = null;
            @stream_select($read, $write, $except, 0, 200000);
        }
        if ($in) {
            @fclose($pipes[0]);
            fclose($in);
        }
        fclose($pipes[1]);
        $code = proc_close($proc);
        if ($result_code == -1) {
            $result_code = $code;
        }
        if ($result_code == 0 && ($size > 0 || $total_lines > 0)) {
            call_user_func($progress, 1, 1, true);
        }
        $last_lines = preg_split('/\r\n|\n|\r/', rtrim($buffer));
        if (!is_array($output)) {
            $output = array();
        }
        if ($keep) {
            foreach ($last_lines as $line) {
                $output[] = rtrim($line);
            }
        }
        return $buffer === '' ? '' : rtrim(end($last_lines));
    }

    private function flush()
    {
        flush();
        if (ob_get_level() > 0) {
            @ob_flush();
        }
    }
}
