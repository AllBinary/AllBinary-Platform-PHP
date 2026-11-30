<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\string;

class ServletStrings extends \java\lang\Object_ {
    public $DOPOST = null;
    public $DOGET = null;
    public $REQUEST_EXCEPTION = null;
    public static $jci_ServletStrings = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ServletStrings) {
            return;
        }
        self::$jci_ServletStrings = true;
        self::$instance = (new \org\allbinary\logic\string\ServletStrings())->jinit_ServletStrings_0();
    }

    public function initFields_ServletStrings() {
        $this->DOPOST = 'doPost';
        $this->DOGET = 'doGet';
        $this->REQUEST_EXCEPTION = 'Request Failed';
        return $this;
    }

    public function jinit_ServletStrings_0() {
        $this->jinit_Object_0();
        $this->initFields_ServletStrings();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\logic\string\ServletStrings::jclinit();

