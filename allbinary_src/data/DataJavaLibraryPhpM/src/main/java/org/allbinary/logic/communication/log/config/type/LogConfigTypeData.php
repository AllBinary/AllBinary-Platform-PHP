<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\log\config\type;

class LogConfigTypeData extends \java\lang\Object_ {
    public $NAME = null;
    public $DESCRIPTION = null;
    public static $jci_LogConfigTypeData = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_LogConfigTypeData) {
            return;
        }
        self::$jci_LogConfigTypeData = true;
        self::$instance = (new \org\allbinary\logic\communication\log\config\type\LogConfigTypeData())->jinit_LogConfigTypeData_0();
    }

    public function initFields_LogConfigTypeData() {
        $this->NAME = 'LOG_CONFIG_TYPE_NAME';
        $this->DESCRIPTION = 'LOG_CONFIG_TYPE_DESCRIPTION';
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_LogConfigTypeData_0() {
        $this->jinit_Object_0();
        $this->initFields_LogConfigTypeData();
        return $this;
    }
}

\org\allbinary\logic\communication\log\config\type\LogConfigTypeData::jclinit();

