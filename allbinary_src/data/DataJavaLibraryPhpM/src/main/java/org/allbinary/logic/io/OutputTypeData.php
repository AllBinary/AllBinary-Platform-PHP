<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\io;

class OutputTypeData extends \java\lang\Object_ {
    public $NAME = null;
    public static $jci_OutputTypeData = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_OutputTypeData) {
            return;
        }
        self::$jci_OutputTypeData = true;
        self::$instance = (new \org\allbinary\logic\io\OutputTypeData())->jinit_OutputTypeData_0();
    }

    public function initFields_OutputTypeData() {
        $this->NAME = 'OUTPUT_TYPE_NAME';
        return $this;
    }
    public function jinit_OutputTypeData_0() {
        $this->jinit_Object_0();
        $this->initFields_OutputTypeData();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\logic\io\OutputTypeData::jclinit();

