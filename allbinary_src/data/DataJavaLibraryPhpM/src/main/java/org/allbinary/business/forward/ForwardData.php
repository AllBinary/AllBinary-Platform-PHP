<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\forward;

class ForwardData extends \java\lang\Object_ {
    public $PAGE = null;
    public $NAME = null;
    public $VALUE = null;
    public static $jci_ForwardData = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ForwardData) {
            return;
        }
        self::$jci_ForwardData = true;
        self::$instance = (new \org\allbinary\business\forward\ForwardData())->jinit_ForwardData_0();
    }

    public function initFields_ForwardData() {
        $this->PAGE = 'FORWARD_PAGE';
        $this->NAME = 'FORWARD_NAME';
        $this->VALUE = 'FORWARD_VALUE';
        return $this;
    }
    public function jinit_ForwardData_0() {
        $this->jinit_Object_0();
        $this->initFields_ForwardData();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\business\forward\ForwardData::jclinit();

