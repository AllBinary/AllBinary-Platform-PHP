<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\state;

class RaceGameStateFactory extends \java\lang\Object_ {
    public $START_GAME_STATE = null;
    public $YELLOW_LIGHT_GAME_STATE = null;
    public $RED_LIGHT_GAME_STATE = null;
    public static $jci_RaceGameStateFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_RaceGameStateFactory) {
            return;
        }
        self::$jci_RaceGameStateFactory = true;
        self::$instance = \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT;
    }

    public function initFields_RaceGameStateFactory() {
        $this->START_GAME_STATE = \org\allbinary\game\state\GameStateFactory::getInstance_0()->createGameState_1('START_GAME_STATE');
        $this->YELLOW_LIGHT_GAME_STATE = \org\allbinary\game\state\GameStateFactory::getInstance_0()->createGameState_1('YELLOW_LIGHT_GAME_STATE');
        $this->RED_LIGHT_GAME_STATE = \org\allbinary\game\state\GameStateFactory::getInstance_0()->createGameState_1('RED_LIGHT_GAME_STATE');
        return $this;
    }

    public function jinit_RaceGameStateFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_RaceGameStateFactory();
        return $this;
    }
    public static function getInstance_0() {
        if ((\JR::same(self::$instance, \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT))) {
            self::$instance = (new \org\allbinary\game\state\RaceGameStateFactory())->jinit_RaceGameStateFactory_0();
        }
        return self::$instance;
    }
}

\org\allbinary\game\state\RaceGameStateFactory::jclinit();

