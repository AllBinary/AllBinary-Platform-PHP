<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\io;

class InputTypeData extends \java\lang\Object_ {
    public $NAME = null;
    public static $jci_InputTypeData = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_InputTypeData) {
            return;
        }
        self::$jci_InputTypeData = true;
        self::$instance = (new \org\allbinary\logic\io\InputTypeData())->jinit_InputTypeData_0();
    }

    public function initFields_InputTypeData() {
        $this->NAME = 'INPUT_TYPE_NAME';
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_InputTypeData_0() {
        $this->jinit_Object_0();
        $this->initFields_InputTypeData();
        return $this;
    }
}

\org\allbinary\logic\io\InputTypeData::jclinit();

