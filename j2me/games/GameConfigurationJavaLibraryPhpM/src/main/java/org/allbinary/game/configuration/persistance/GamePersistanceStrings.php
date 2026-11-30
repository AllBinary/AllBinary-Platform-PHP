<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\configuration\persistance;

class GamePersistanceStrings extends \java\lang\Object_ {
    public $SAVED_GAME_RECORD_ID = null;
    public $SAVED_GAME_CONFIGURATION_RECORD_ID = null;
    public $DEFAULT_INPUT_MAPPING_RECORD_ID = null;
    public $SAVED_INPUT_CONFIGURATION_RECORD_ID = null;
    public static $jci_GamePersistanceStrings = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_GamePersistanceStrings) {
            return;
        }
        self::$jci_GamePersistanceStrings = true;
        self::$instance = (new \org\allbinary\game\configuration\persistance\GamePersistanceStrings())->jinit_GamePersistanceStrings_0();
    }

    public function initFields_GamePersistanceStrings() {
        $this->SAVED_GAME_RECORD_ID = '_SG';
        $this->SAVED_GAME_CONFIGURATION_RECORD_ID = '_SGC';
        $this->DEFAULT_INPUT_MAPPING_RECORD_ID = '_DIM';
        $this->SAVED_INPUT_CONFIGURATION_RECORD_ID = '_SIC';
        return $this;
    }

    public function jinit_GamePersistanceStrings_0() {
        $this->jinit_Object_0();
        $this->initFields_GamePersistanceStrings();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\game\configuration\persistance\GamePersistanceStrings::jclinit();

