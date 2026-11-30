<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\configuration\persistance;

class GamePersistanceSingleton extends \org\allbinary\game\configuration\persistance\KeyValuePersistance {
    public static $jci_GamePersistanceSingleton = false;
    public static $GAME_PERSISTANCE = null;

    public static function jclinit() {
        if (self::$jci_GamePersistanceSingleton) {
            return;
        }
        self::$jci_GamePersistanceSingleton = true;
        self::$GAME_PERSISTANCE = (new \org\allbinary\game\configuration\persistance\GamePersistanceSingleton())->jinit_GamePersistanceSingleton_0();
    }

    public function initFields_GamePersistanceSingleton() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$GAME_PERSISTANCE;
    }
    public function jinit_GamePersistanceSingleton_0() {
        $this->jinit_KeyValuePersistance_1(\org\allbinary\game\configuration\persistance\GamePersistanceStrings::getInstance_0()->SAVED_GAME_RECORD_ID);
        $this->initFields_GamePersistanceSingleton();
        return $this;
    }
}

\org\allbinary\game\configuration\persistance\GamePersistanceSingleton::jclinit();

