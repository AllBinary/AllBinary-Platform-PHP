<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\log;

class LogData extends \java\lang\Object_ {
    public $MAX = 0;
    public $extension = null;
    public $backupFileExt = null;
    public $ALLBINARY = null;
    public $NAME = null;
    public $DESCRIPTION = null;
    public static $jci_LogData = false;

    public static function jclinit() {
        if (self::$jci_LogData) {
            return;
        }
        self::$jci_LogData = true;
    }

    public function initFields_LogData() {
        $this->MAX = 5000000;
        $this->extension = 'log';
        $this->backupFileExt = (((\JR::s(\org\allbinary\logic\io\path\AbPathData::getInstance_0()->EXTENSION_SEP) . 'bak') . \JR::s(\org\allbinary\logic\io\path\AbPathData::getInstance_0()->EXTENSION_SEP)) . 'txt');
        $this->ALLBINARY = 'allbinary';
        $this->NAME = 'LOG_NAME';
        $this->DESCRIPTION = 'LOG_DESCRIPTION';
        return $this;
    }

    public function jinit_LogData_0() {
        $this->jinit_Object_0();
        $this->initFields_LogData();
        return $this;
    }
}

\org\allbinary\logic\communication\log\LogData::jclinit();

