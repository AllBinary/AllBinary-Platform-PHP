<?php
// Generated Code Do Not Modify
namespace org\allbinary\game;

class BasicHighScoresGameInfoFactory extends \java\lang\Object_ {
    public $MULTI_PLAYER_SERVER = null;
    public $SINGLE_PLAYER_SERVER = null;
    public static $jci_BasicHighScoresGameInfoFactory = false;
    public static $SINGLETON = null;

    public static function jclinit() {
        if (self::$jci_BasicHighScoresGameInfoFactory) {
            return;
        }
        self::$jci_BasicHighScoresGameInfoFactory = true;
        self::$SINGLETON = (new \org\allbinary\game\BasicHighScoresGameInfoFactory())->jinit_BasicHighScoresGameInfoFactory_0();
    }

    public function initFields_BasicHighScoresGameInfoFactory() {
        $this->MULTI_PLAYER_SERVER = (new \org\allbinary\game\GameInfo())->jinit_GameInfo_5(\org\allbinary\game\GameTypeFactory::getInstance_0()->MULTI_PLAYER, \org\allbinary\game\GameMode::$SERVER, \org\allbinary\game\PlayerTypesFactory::getInstance_0()->PLAYER_TYPE_ONE, 0, 0);
        $this->SINGLE_PLAYER_SERVER = (new \org\allbinary\game\GameInfo())->jinit_GameInfo_5(\org\allbinary\game\GameTypeFactory::getInstance_0()->SINGLE_PLAYER, \org\allbinary\game\GameMode::$SERVER, \org\allbinary\game\PlayerTypesFactory::getInstance_0()->PLAYER_TYPE_ONE, 0, 0);
        return $this;
    }

    public function jinit_BasicHighScoresGameInfoFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_BasicHighScoresGameInfoFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$SINGLETON;
    }
}

\org\allbinary\game\BasicHighScoresGameInfoFactory::jclinit();

