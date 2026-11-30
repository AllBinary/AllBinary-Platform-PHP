<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\io;

class InputOutputTypeData extends \java\lang\Object_ {
    public $NAME = null;
    public $FILE = null;
    public $RESPONSE = null;
    public $DB = null;
    public $JSP = null;
    public $JSP_FRAGMENT = null;
    public $PHP = null;
    public $ASP = null;
    public $PL = null;
    public $DEFAULT = null;
    public $DEFAULT_FRAGMENT = null;
    public static $jci_InputOutputTypeData = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_InputOutputTypeData) {
            return;
        }
        self::$jci_InputOutputTypeData = true;
        self::$instance = (new \org\allbinary\logic\io\InputOutputTypeData())->jinit_InputOutputTypeData_0();
    }

    public function initFields_InputOutputTypeData() {
        $this->NAME = 'INPUT_OUTPUT_TYPE_NAME';
        $this->FILE = 'INPUT_OUTPUT_TYPE_FILE';
        $this->RESPONSE = 'INPUT_OUTPUT_TYPE_RESPONSE';
        $this->DB = 'INPUT_OUTPUT_TYPE_DB';
        $this->JSP = 'jsp';
        $this->JSP_FRAGMENT = 'jspf';
        $this->PHP = 'php';
        $this->ASP = 'asp';
        $this->PL = 'pl';
        $this->DEFAULT = $this->JSP;
        $this->DEFAULT_FRAGMENT = $this->JSP_FRAGMENT;
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_InputOutputTypeData_0() {
        $this->jinit_Object_0();
        $this->initFields_InputOutputTypeData();
        return $this;
    }
}

\org\allbinary\logic\io\InputOutputTypeData::jclinit();

