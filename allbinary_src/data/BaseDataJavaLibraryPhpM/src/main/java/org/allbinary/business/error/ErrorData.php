<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\error;

class ErrorData extends \java\lang\Object_ {
    public $NAME = null;
    public $TEXT = null;
    public static $jci_ErrorData = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ErrorData) {
            return;
        }
        self::$jci_ErrorData = true;
        self::$instance = (new \org\allbinary\business\error\ErrorData())->jinit_ErrorData_0();
    }

    public function initFields_ErrorData() {
        $this->NAME = 'ERROR_NAME';
        $this->TEXT = 'ERROR_TEXT';
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_ErrorData_0() {
        $this->jinit_Object_0();
        $this->initFields_ErrorData();
        return $this;
    }
}

\org\allbinary\business\error\ErrorData::jclinit();

