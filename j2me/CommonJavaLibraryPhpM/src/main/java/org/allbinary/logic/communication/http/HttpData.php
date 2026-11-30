<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\http;

class HttpData extends \java\lang\Object_ {
    public $EQUALS = null;
    public $PARAM_SEP = null;
    public $URL_PARAM_SEP = null;
    public $URL_LABEL = null;
    public static $jci_HttpData = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_HttpData) {
            return;
        }
        self::$jci_HttpData = true;
        self::$instance = (new \org\allbinary\logic\communication\http\HttpData())->jinit_HttpData_0();
    }

    public function initFields_HttpData() {
        $this->URL_LABEL = 'Url: ';
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_HttpData_0() {
        $this->jinit_Object_0();
        $this->initFields_HttpData();
        $commonSeps = \org\allbinary\string\CommonSeps::getInstance_0();
        $this->EQUALS = $commonSeps->EQUALS;
        $this->PARAM_SEP = $commonSeps->AMPERSAND;
        $this->URL_PARAM_SEP = $commonSeps->QUESTION;
        return $this;
    }
}

\org\allbinary\logic\communication\http\HttpData::jclinit();

