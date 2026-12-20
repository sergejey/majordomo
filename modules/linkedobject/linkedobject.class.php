<?php
/**
 * LinkedObject
 *
 * Linkedobject
 *
 * @package project
 * @author Serge J. <sergejey@gmail.com>
 * @copyright https://majordomohome.com/ (c)
 * @version 0.1 (wizard, 13:11:32 [Nov 19, 2014])
 */
//
//
class linkedobject extends module
{
    var $property_field;
    var $method_field;
    var $table_editor;

    /**
     * linkedobject
     *
     * Module class constructor
     *
     * @access private
     */
    function __construct()
    {
        $this->name = "linkedobject";
        $this->title = "<#LANG_LINKEDOBJECT#>";
        $this->module_category = "<#LANG_SECTION_SYSTEM#>";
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


        global $op;
        global $ajax;
        global $object;
        global $uniq;
        global $first_run;

        if (!$first_run) {
            $out['FIRST_RUN'] = 1;
            $first_run = 1;
        }

        if (isset($this->width)) {
            $ifPX = substr($this->width, -1);
            if ($ifPX != 'x' && $ifPX != '%') $this->width = $this->width . 'px';

            $out['WIDTH'] = $this->width;
        } else {
            $out['WIDTH'] = '90%';
        }

        if ($uniq) {
            $out['UNIQ'] = $uniq;
        } else {
            $out['UNIQ'] = rand(0, 999999);
        }

        if ($op == 'redirect') {
            $device_id = gr('device_id', 'int');
            if ($device_id) {
                redirect(ROOTHTML . 'panel/devices/' . $device_id . '.html?tab=settings','',1);
            }

            $object = gr('object');
            $sub = gr('sub');
            if (!$object) {
                redirect(ROOTHTML);
            }
            $obj = getObject($object);
            if (!$obj) {
                redirect(ROOTHTML);
            }
            if ($sub != '') {
                redirect(ROOTHTML . 'panel/class/' . $obj->class_id . '/object/' . $obj->id . '/' . $sub . '.html');
            } else {
                redirect(ROOTHTML . 'panel/class/' . $obj->class_id . '/object/' . $obj->id . '.html');
            }
        }

        if ($ajax == 1) {

            if ($op == 'objects') {
                $res = array();
                $tmp = SQLSelect("SELECT ID, TITLE, DESCRIPTION FROM objects ORDER BY CLASS_ID, TITLE");
                $total = count($tmp);
                for ($i = 0; $i < $total; $i++) {
                    $res[] = $tmp[$i];
                }
                $res[] = array('ID' => 'scripts', 'TITLE' => 'AllScripts', 'DESCRIPTION' => LANG_SCRIPTS);
                $res['OBJECTS'] = $res;

                //$tmp=SQLSelectOne("SELECT TITLE FROM objects ORDER BY ID DESC LIMIT 1");
                //$res['LATEST_OBJECT']=$tmp['TITLE'];
                $res['LATEST_OBJECT'] = '';
                header('Content-type:application/json');
                echo json_encode($res);
            }

            if ($op == 'properties') {
                $res = array();
                $properties = array();
                do {
                    if (!$object) break;
                    if ($object == 'AllScripts') break;
                    $obj = getObject($object);
                    if (isset($obj->device_id)) {
                        $res['DEVICE_ID'] = $obj->device_id;
                    }
                    if (!$obj) break;
                    $parent_properties = $obj->getParentProperties($obj->class_id, '', 1);
                    if ($parent_properties && is_array($parent_properties)) {
                        foreach ($parent_properties as $v) {
                            $properties[] = $v;
                        }
                    }
                    $tmp = SQLSelect("SELECT * FROM properties WHERE OBJECT_ID='" . (int)$obj->id . "'");
                    if ($tmp && is_array($tmp)) {
                        foreach ($tmp as $i) {
                            $properties[] = $i;
                        }
                    }
                } while (0);
                $res['PROPERTIES'] = $properties;
                header('Content-type:application/json');
                echo json_encode($res);
            }

            if ($op == 'methods') {
                $res = array();
                $properties = array();
                do {
                    if (!$object) break;
                    if ($object == 'AllScripts') {
                        $properties = SQLSelect("SELECT TITLE FROM scripts ORDER BY TITLE");
                        break;
                    }
                    $obj = getObject($object);
                    if (!$obj) break;
                    $parent_properties = $obj->getParentMethods($obj->class_id, '', 1);
                    if ($parent_properties && is_array($parent_properties)) {
                        foreach ($parent_properties as $v) {
                            if (!isset($seen[$v['TITLE']])) {
                                $properties[] = $v;
                                $seen[$v['TITLE']] = 1;
                            }
                        }
                    }
                    $tmp = SQLSelect("SELECT * FROM methods WHERE OBJECT_ID='" . (int)$obj->id . "'");
                    if ($tmp && is_array($tmp)) {
                        foreach ($tmp as $i) {
                            if (!isset($seen[$i['TITLE']])) {
                                $properties[] = $i;
                                $seen[$i['TITLE']] = 1;
                            }
                        }
                    }
                } while (0);
                $res['METHODS'] = $properties;
                header('Content-type:application/json');
                echo json_encode($res);
            }


            exit;
        }

        // Table mode: one shared block moves between rows, rows only register their inputs
        if ($this->table_editor && $this->object_field
            && preg_match('/^[\w\[\]-]+$/', $this->object_field . $this->property_field . $this->method_field)) {
            static $table_uniq = '';
            $out['TABLE_OBJECT'] = $this->object_field;
            $out['TABLE_PROPERTY'] = $this->property_field;
            $out['TABLE_METHOD'] = $this->method_field;
            if ($table_uniq) {
                $out['TABLE_ROW_ONLY'] = 1;
                $this->object_field = $this->property_field = $this->method_field = '';
            } else {
                $table_uniq = $out['UNIQ'];
                $out['TABLE_EDITOR'] = 1;
                // device links for all rows without per-row requests, same rule as objects::device_id
                $devices = array();
                $recs = SQLSelect("SELECT TITLE, SYSTEM FROM objects WHERE SYSTEM LIKE 'sdevice%'");
                foreach ((array)$recs as $rec) {
                    if (preg_match('/^sdevice(\d+)/', $rec['SYSTEM'], $m)) $devices[$rec['TITLE']] = (int)$m[1];
                }
                $out['TABLE_DEVICES'] = json_encode((object)$devices, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
                $this->object_field = 'linked_object_proxy' . $table_uniq;
                if ($this->property_field) $this->property_field = 'linked_property_proxy' . $table_uniq;
                if ($this->method_field) $this->method_field = 'linked_method_proxy' . $table_uniq;
            }
            $out['TABLE_UNIQ'] = $table_uniq;
        }

        if ($this->object_field) {
            $objects = SQLSelect("SELECT objects.CLASS_ID, objects.TITLE, objects.DESCRIPTION, classes.TITLE AS CLASS_NAME FROM objects JOIN classes ON CLASS_ID=classes.ID ORDER BY CLASS_ID, TITLE");

            $objects[] = array('ID' => 'scripts', 'TITLE' => 'AllScripts', 'DESCRIPTION' => LANG_SCRIPTS);

            $total = count($objects);
            $old_class_id = 0;

            $list_result = '';

            if ($total) {
                $objects[0]['FIRST'] = 1;
                $objects[$total - 1]['LAST'] = 1;
                for ($i = 0; $i < $total; $i++) {
                    if (isset($objects[$i]['CLASS_ID']) && $objects[$i]['CLASS_ID'] != $old_class_id) {
                        $objects[$i]['NEW_GROUP'] = 1;
                        $old_class_id = $objects[$i]['CLASS_ID'];
                        if ($i > 0) {
                            $list_result .= '</optgroup>';
                        }
                        $list_result .= '<optgroup label="' . $objects[$i]['CLASS_NAME'] . '">';
                    }

                    $value = $objects[$i]['TITLE'];
                    $list_result .= '<option value="' . $value . '">';
                    $list_result .= $objects[$i]['TITLE'];
                    if ($objects[$i]['DESCRIPTION'] != '') {
                        $list_result .= ' - ' . $objects[$i]['DESCRIPTION'];
                    }
                    $list_result .= '</option>';
                }
                $list_result .= '</optgroup>';
            }
            $out['OBJECTS_LIST_RESULT'] = $list_result;

            /*
			foreach($objects as $key => $object) {
				if($object['CLASS_ID'] != $objects[$key-1]['CLASS_ID']) {
					$objects[$key]['NEW_GROUP_START'] = 1; 
				} else {
					$objects[$key]['NEW_GROUP_START'] = 0; 
				}
				if($object['CLASS_ID'] != $objects[$key+1]['CLASS_ID']) {
					$objects[$key]['NEW_GROUP_END'] = 1; 
				} else {
					$objects[$key]['NEW_GROUP_END'] = 0; 
				}
			}
            */


            //echo '<pre>';
            //var_dump($objects);
            //die();


            $out['OBJECTS'] = $objects;
            $out['OBJECT_FIELD'] = $this->object_field;
        }

        if ($this->property_field) {
            $out['PROPERTY_FIELD'] = $this->property_field;
        }

        if ($this->method_field) {
            $out['METHOD_FIELD'] = $this->method_field;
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

    /**
     * Install
     *
     * Module installation routine
     *
     * @access private
     */
    function install($data = '')
    {
        parent::install();
        SQLExec("UPDATE project_modules SET HIDDEN=1 WHERE NAME LIKE '" . $this->name . "'");
    }
// --------------------------------------------------------------------
}

/*
*
* TW9kdWxlIGNyZWF0ZWQgTm92IDE5LCAyMDE0IHVzaW5nIFNlcmdlIEouIHdpemFyZCAoQWN0aXZlVW5pdCBJbmMgd3d3LmFjdGl2ZXVuaXQuY29tKQ==
*
*/
?>
