<?php
// Generated Code Do Not Modify
namespace org\allbinary\game;

class GameType extends \java\lang\Object_ {
    public $name = null;
    public static $jci_GameType = false;

    public static function jclinit() {
        if (self::$jci_GameType) {
            return;
        }
        self::$jci_GameType = true;
    }

    public function initFields_GameType() {
        return $this;
    }
    public function jinit_GameType_1($name) {
        $this->jinit_Object_0();
        $this->initFields_GameType();
        $this->name = $name;
        return $this;
    }
    public function toString_0() {
        return $this->name;
    }
}

\org\allbinary\game\GameType::jclinit();

