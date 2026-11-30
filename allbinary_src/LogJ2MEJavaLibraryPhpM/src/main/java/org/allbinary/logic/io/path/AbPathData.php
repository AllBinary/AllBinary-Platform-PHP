<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\io\path;

class AbPathData extends \java\lang\Object_ {
    public $EXTENSION_SEP = null;
    public $SEPARATORCHAR = 0;
    public $SEPARATOR = null;
    public static $jci_AbPathData = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_AbPathData) {
            return;
        }
        self::$jci_AbPathData = true;
        self::$instance = (new \org\allbinary\logic\io\path\AbPathData())->jinit_AbPathData_0();
    }

    public function initFields_AbPathData() {
        $this->EXTENSION_SEP = \org\allbinary\string\CommonSeps::getInstance_0()->PERIOD;
        $this->SEPARATORCHAR = 47;
        $this->SEPARATOR = \org\allbinary\string\CommonSeps::getInstance_0()->FORWARD_SLASH;
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_AbPathData_0() {
        $this->jinit_Object_0();
        $this->initFields_AbPathData();
        return $this;
    }
}

\org\allbinary\logic\io\path\AbPathData::jclinit();

