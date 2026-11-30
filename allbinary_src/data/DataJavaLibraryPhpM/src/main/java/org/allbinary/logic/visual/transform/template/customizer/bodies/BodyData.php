<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\transform\template\customizer\bodies;

class BodyData extends \java\lang\Object_ {
    public $NAME = null;
    public $VIEWNAMEKEY = null;
    public $MIN = 0;
    public static $jci_BodyData = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_BodyData) {
            return;
        }
        self::$jci_BodyData = true;
        self::$instance = (new \org\allbinary\logic\visual\transform\template\customizer\bodies\BodyData())->jinit_BodyData_0();
    }

    public function initFields_BodyData() {
        $this->NAME = 'BODY_NAME';
        $this->VIEWNAMEKEY = 'Body';
        $this->MIN = 0;
        return $this;
    }
    public function jinit_BodyData_0() {
        $this->jinit_Object_0();
        $this->initFields_BodyData();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\logic\visual\transform\template\customizer\bodies\BodyData::jclinit();

