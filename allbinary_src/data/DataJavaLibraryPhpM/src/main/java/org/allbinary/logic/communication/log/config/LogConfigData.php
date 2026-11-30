<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\log\config;

class LogConfigData extends \java\lang\Object_ {
    public $NAME = null;
    public $DESCRIPTION = null;
    public $FILE = null;
    public static $jci_LogConfigData = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_LogConfigData) {
            return;
        }
        self::$jci_LogConfigData = true;
        self::$instance = (new \org\allbinary\logic\communication\log\config\LogConfigData())->jinit_LogConfigData_0();
    }

    public function initFields_LogConfigData() {
        $this->NAME = 'LOG_CONFIG_NAME';
        $this->DESCRIPTION = 'LOG_CONFIG_DESCRIPTION';
        $this->FILE = 'LOG_CONFIG_FILE';
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_LogConfigData_0() {
        $this->jinit_Object_0();
        $this->initFields_LogConfigData();
        return $this;
    }
}

\org\allbinary\logic\communication\log\config\LogConfigData::jclinit();

