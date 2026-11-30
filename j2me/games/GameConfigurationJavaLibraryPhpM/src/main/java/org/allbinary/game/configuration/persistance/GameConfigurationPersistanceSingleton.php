<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\configuration\persistance;

class GameConfigurationPersistanceSingleton extends \org\allbinary\game\configuration\persistance\KeyValuePersistance {
    public static $jci_GameConfigurationPersistanceSingleton = false;
    public static $GAME_PERSISTANCE = null;

    public static function jclinit() {
        if (self::$jci_GameConfigurationPersistanceSingleton) {
            return;
        }
        self::$jci_GameConfigurationPersistanceSingleton = true;
        self::$GAME_PERSISTANCE = (new \org\allbinary\game\configuration\persistance\GameConfigurationPersistanceSingleton())->jinit_GameConfigurationPersistanceSingleton_0();
    }

    public function initFields_GameConfigurationPersistanceSingleton() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$GAME_PERSISTANCE;
    }
    public function jinit_GameConfigurationPersistanceSingleton_0() {
        $this->jinit_KeyValuePersistance_1(\org\allbinary\game\configuration\persistance\GamePersistanceStrings::getInstance_0()->SAVED_GAME_CONFIGURATION_RECORD_ID);
        $this->initFields_GameConfigurationPersistanceSingleton();
        return $this;
    }
}

\org\allbinary\game\configuration\persistance\GameConfigurationPersistanceSingleton::jclinit();

