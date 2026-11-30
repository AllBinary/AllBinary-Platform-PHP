<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\state;

class GameState extends \java\lang\Object_ {
    public $name = null;
    public static $jci_GameState = false;

    public static function jclinit() {
        if (self::$jci_GameState) {
            return;
        }
        self::$jci_GameState = true;
    }

    public function initFields_GameState() {
        return $this;
    }
    public function jinit_GameState_2($name, $state) {
        $this->jinit_Object_0();
        $this->initFields_GameState();
        $this->name = $name;
        return $this;
    }
    public function toString_0() {
        return $this->name;
    }
}

\org\allbinary\game\state\GameState::jclinit();

