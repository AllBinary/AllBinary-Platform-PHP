<?php
// Generated Code Do Not Modify
namespace org\allbinary\midlet;

class MidletStrings extends \java\lang\Object_ {
    public $COMMAND_ACTION = null;
    public static $jci_MidletStrings = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_MidletStrings) {
            return;
        }
        self::$jci_MidletStrings = true;
        self::$instance = (new \org\allbinary\midlet\MidletStrings())->jinit_MidletStrings_0();
    }

    public function initFields_MidletStrings() {
        $this->COMMAND_ACTION = 'commandAction';
        return $this;
    }

    public function jinit_MidletStrings_0() {
        $this->jinit_Object_0();
        $this->initFields_MidletStrings();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\midlet\MidletStrings::jclinit();

