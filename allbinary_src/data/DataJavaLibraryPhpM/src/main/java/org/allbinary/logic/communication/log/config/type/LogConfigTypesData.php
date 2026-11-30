<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\log\config\type;

class LogConfigTypesData extends \java\lang\Object_ {
    public $NAME = null;
    public $DESCRIPTION = null;
    public static $jci_LogConfigTypesData = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_LogConfigTypesData) {
            return;
        }
        self::$jci_LogConfigTypesData = true;
        self::$instance = (new \org\allbinary\logic\communication\log\config\type\LogConfigTypesData())->jinit_LogConfigTypesData_0();
    }

    public function initFields_LogConfigTypesData() {
        $this->NAME = 'LOG_CONFIG_TYPES_NAME';
        $this->DESCRIPTION = 'LOG_CONFIG_TYPES_DESCRIPTION';
        return $this;
    }

    public function jinit_LogConfigTypesData_0() {
        $this->jinit_Object_0();
        $this->initFields_LogConfigTypesData();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\logic\communication\log\config\type\LogConfigTypesData::jclinit();

