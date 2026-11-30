<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input;

class GameKey extends \org\allbinary\game\input\Input {
    public static $jci_GameKey = false;
    public static $NULL_GAME_KEY = null;

    public static function jclinit() {
        if (self::$jci_GameKey) {
            return;
        }
        self::$jci_GameKey = true;
        self::$NULL_GAME_KEY = (new \org\allbinary\game\input\GameKey())->jinit_GameKey_2(-1, \org\allbinary\logic\string\StringUtil::getInstance_0()->NULL_STRING);
    }

    public function initFields_GameKey() {
        return $this;
    }
    public function jinit_GameKey_2($key, $name) {
        $this->jinit_Input_2($key, $name);
        $this->initFields_GameKey();
        return $this;
    }
    public function toString_0() {
        return (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('GameKey ')->append_1(parent::toString_0())->toString_0();
    }
}

\org\allbinary\game\input\GameKey::jclinit();

