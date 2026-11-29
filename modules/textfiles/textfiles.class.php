<?php
/**
 * Textfiles
 *
 * Textfiles
 *
 * @package project
 * @author Serge J. <sergejey@gmail.com>
 * @copyright https://majordomohome.com/ (c)
 * @version 0.1 (wizard, 15:09:42 [Sep 30, 2014])
 */
//
//
class textfiles extends module
{
    /**
     * textfiles
     *
     * Module class constructor
     *
     * @access private
     */
    function __construct()
    {
        $this->name = "textfiles";
        $this->title = "<#LANG_MODULE_TEXTFILES#>";
        $this->module_category = "<#LANG_SECTION_SETTINGS#>";
        $this->checkInstalled();
    }

    /**
     * saveParams
     *
     * Saving module parameters
     *
     * @access public
     */
    function saveParams($data = 0)
    {
        $p = array();
        if (isset($this->id)) {
            $p["id"] = $this->id;
        }
        if (isset($this->view_mode)) {
            $p["view_mode"] = $this->view_mode;
        }
        if (isset($this->edit_mode)) {
            $p["edit_mode"] = $this->edit_mode;
        }
        if (isset($this->tab)) {
            $p["tab"] = $this->tab;
        }
        return parent::saveParams($p);
    }

    /**
     * getParams
     *
     * Getting module parameters from query string
     *
     * @access public
     */
    function getParams()
    {
        global $id;
        global $mode;
        global $view_mode;
        global $edit_mode;
        global $tab;
        if (isset($id)) {
            $this->id = $id;
        }
        if (isset($mode)) {
            $this->mode = $mode;
        }
        if (isset($view_mode)) {
            $this->view_mode = $view_mode;
        }
        if (isset($edit_mode)) {
            $this->edit_mode = $edit_mode;
        }
        if (isset($tab)) {
            $this->tab = $tab;
        }
    }

    /**
     * Run
     *
     * Description
     *
     * @access public
     */
    function run()
    {
        global $session;
        $out = array();
        if ($this->action == 'admin') {
            $this->admin($out);
        } else {
            $this->usual($out);
        }
        if (isset($this->owner->action)) {
            $out['PARENT_ACTION'] = $this->owner->action;
        }
        if (isset($this->owner->name)) {
            $out['PARENT_NAME'] = $this->owner->name;
        }
        $out['VIEW_MODE'] = $this->view_mode;
        $out['EDIT_MODE'] = $this->edit_mode;
        $out['MODE'] = $this->mode;
        $out['ACTION'] = $this->action;
        if ($this->single_rec) {
            $out['SINGLE_REC'] = 1;
        }
        $this->data = $out;
        $p = new parser(DIR_TEMPLATES . $this->name . "/" . $this->name . ".html", $this->data, $this);
        $this->result = $p->result;
    }

    /**
     * BackEnd
     *
     * Module backend
     *
     * @access public
     */
    function admin(&$out)
    {

        global $file;

        if ($file != '' && preg_match('/[\/\\\\\x00]|^\.{1,2}$/', (string)$file)) {
            $file = '';
        }

        if ($this->view_mode == '') {

            $files = array();

            $dir = ROOT . 'cms/texts';
            $handle = opendir($dir);
            while (false !== $thing = readdir($handle)) {
                if ($thing == '.' || $thing == '..') continue;
                if (preg_match('/(.+?)\.txt$/', $thing, $m)) {
                    $files[] = array('FILENAME' => $m[1], 'FILENAME_URL' => urlencode($m[1]));
                }
            }
            closedir($handle);


            $out['FILES'] = $files;

        } elseif ($this->view_mode == 'delete_file' && $file != '') {
            @unlink(ROOT . 'cms/texts/' . $file . ".txt");
            $this->redirect("?");

        } elseif ($this->view_mode == 'edit_file') {

            if ($this->mode == 'update' && $file != '') {
                $data = gr('data');
                SaveFile(ROOT . 'cms/texts/' . $file . ".txt", trim($data));
                $out['OK'] = 1;
            }
            if ($file != '' && file_exists(ROOT . 'cms/texts/' . $file . ".txt")) {
                $data = LoadFile(ROOT . 'cms/texts/' . $file . ".txt");
                $out['DATA'] = htmlspecialchars($data);
            }
            if ($file) {
                $out['FILE'] = $file;
                $out['FILE_URL'] = urlencode($out['FILE']);
                if (preg_match('/panelBlock/', $file)) {
                    $out['ADD_EDITOR'] = 1;
                    if (!isset($out['DATA'])) {
                        $out['DATA'] = <<<FF
<div class="panel panel-default">
 <div class="panel-heading">
  Panel title
 </div>
 <div class="panel-body">
 ...
 </div>
</div>
FF;
                    }
                }

            }



        }

    }

    /**
     * FrontEnd
     *
     * Module frontend
     *
     * @access public
     */
    function usual(&$out)
    {
        $this->admin($out);
    }

    function processSubscription($event_name, &$details)
    {
        if ($event_name == 'panelBlockLeft' || $event_name == 'panelBlockRight') {
            $filename = ROOT . 'cms/texts/' . $event_name . '.txt';
            if (file_exists($filename)) {
                $out = array();
                $p = new parser($filename, $out, $this);
                return $p->result;
            }
        }
    }

    /**
     * Install
     *
     * Module installation routine
     *
     * @access private
     */
    function install($data = '')
    {
        subscribeToEvent($this->name, 'panelBlockRight');
        subscribeToEvent($this->name, 'panelBlockLeft');
        @umask(0);
        if (!Is_Dir(ROOT . "./cms/texts")) {
            mkdir(ROOT . "./cms/texts", 0777);
        }
        parent::install();
    }
// --------------------------------------------------------------------
}

/*
*
* TW9kdWxlIGNyZWF0ZWQgU2VwIDMwLCAyMDE0IHVzaW5nIFNlcmdlIEouIHdpemFyZCAoQWN0aXZlVW5pdCBJbmMgd3d3LmFjdGl2ZXVuaXQuY29tKQ==
*
*/
?>
