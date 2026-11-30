<?php
// Generated Code Do Not Modify
namespace org\allbinary\game;

class GameInfoData extends \java\lang\Object_ {
    public $GAME_TYPE = null;
    public $GAME_MODE = null;
    public $PLAYER_TYPE = null;
    public $HIGHEST_LEVEL = null;
    public $CURRENT_LEVEL = null;
    public $SOFTWARE_INFORMATION = null;
    public static $jci_GameInfoData = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_GameInfoData) {
            return;
        }
        self::$jci_GameInfoData = true;
        self::$instance = (new \org\allbinary\game\GameInfoData())->jinit_GameInfoData_0();
    }

    public function initFields_GameInfoData() {
        $this->GAME_TYPE = 'GAME_TYPE';
        $this->GAME_MODE = 'GAME_MODE';
        $this->PLAYER_TYPE = 'PLAYER_TYPE';
        $this->HIGHEST_LEVEL = 'HIGHEST_LEVEL';
        $this->CURRENT_LEVEL = 'CURRENT_LEVEL';
        $this->SOFTWARE_INFORMATION = 'SOFTWARE_INFORMATION';
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_GameInfoData_0() {
        $this->jinit_Object_0();
        $this->initFields_GameInfoData();
        return $this;
    }
}

\org\allbinary\game\GameInfoData::jclinit();

