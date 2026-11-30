<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input\mapping;

class GameInputMapping extends \java\lang\Object_ {
    public $name = null;
    public $gameKey = null;
    public static $jci_GameInputMapping = false;

    public static function jclinit() {
        if (self::$jci_GameInputMapping) {
            return;
        }
        self::$jci_GameInputMapping = true;
    }

    public function initFields_GameInputMapping() {
        $this->name = \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
        $this->gameKey = \org\allbinary\game\input\GameKey::$NULL_GAME_KEY;
        return $this;
    }
    public function jinit_GameInputMapping_2($name, $gameKey) {
        $this->jinit_Object_0();
        $this->initFields_GameInputMapping();
        $this->setName_1($name);
        $this->setGameKey_1($gameKey);
        return $this;
    }
    public function setGameKey_1($gameKey) {
        $this->gameKey = $gameKey;
    }
    public function getGameKey_0() {
        return $this->gameKey;
    }
    public function setName_1($name) {
        $this->name = $name;
    }
    public function getName_0() {
        return $this->name;
    }
}

\org\allbinary\game\input\mapping\GameInputMapping::jclinit();

