<?php
// Generated Code Do Not Modify
namespace org\allbinary\globals;

class PATH_GLOBALS extends \java\lang\Object_ {
    public $DATA_PATH = null;
    public $INIT_PATH = null;
    public $VIEWS_PATH = null;
    public $LOG_PATH = null;
    public $BACKUP_PATH = null;
    public static $jci_PATH_GLOBALS = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_PATH_GLOBALS) {
            return;
        }
        self::$jci_PATH_GLOBALS = true;
        self::$instance = (new \org\allbinary\globals\PATH_GLOBALS())->jinit_PATH_GLOBALS_0();
    }

    public function initFields_PATH_GLOBALS() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_PATH_GLOBALS_0() {
        $this->jinit_Object_0();
        $this->initFields_PATH_GLOBALS();
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $abPathData = \org\allbinary\logic\io\path\AbPathData::getInstance_0();
        $stringBuffer->append_1('data');
        $stringBuffer->append_1($abPathData->SEPARATOR);
        $this->DATA_PATH = $stringBuffer->toString_0();
        $stringBuffer->delete_2(0, $stringBuffer->length_0());
        $stringBuffer->append_1($this->DATA_PATH);
        $stringBuffer->append_1(\org\allbinary\string\CommonStrings::getInstance_0()->INIT);
        $stringBuffer->append_1($abPathData->SEPARATOR);
        $this->INIT_PATH = $stringBuffer->toString_0();
        $stringBuffer->delete_2(0, $stringBuffer->length_0());
        $stringBuffer->append_1($this->DATA_PATH);
        $stringBuffer->append_1('log');
        $stringBuffer->append_1($abPathData->SEPARATOR);
        $this->LOG_PATH = $stringBuffer->toString_0();
        $stringBuffer->delete_2(0, $stringBuffer->length_0());
        $stringBuffer->append_1($this->DATA_PATH);
        $stringBuffer->append_1('backup');
        $stringBuffer->append_1($abPathData->SEPARATOR);
        $this->BACKUP_PATH = $stringBuffer->toString_0();
        $stringBuffer->delete_2(0, $stringBuffer->length_0());
        $stringBuffer->append_1($this->INIT_PATH);
        $stringBuffer->append_1('views');
        $stringBuffer->append_1($abPathData->SEPARATOR);
        $this->VIEWS_PATH = $stringBuffer->toString_0();
        return $this;
    }
}

\org\allbinary\globals\PATH_GLOBALS::jclinit();

