<?php
// Generated Code Do Not Modify
namespace org\allbinary\game;

class IntermissionFactory extends \java\lang\Object_ {
    public $START_LEVEL_INTERMISSION_GAME_STATE = null;
    public $WAIT_LEVEL_INTERMISSION_GAME_STATE = null;
    public $SHOW_RESULTS_LEVEL_INTERMISSION_GAME_STATE = null;
    public $SHOW_HIGH_SCORE_LEVEL_INTERMISSION_GAME_STATE = null;
    public static $jci_IntermissionFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_IntermissionFactory) {
            return;
        }
        self::$jci_IntermissionFactory = true;
        self::$instance = (new \org\allbinary\game\IntermissionFactory())->jinit_IntermissionFactory_0();
    }

    public function initFields_IntermissionFactory() {
        $this->START_LEVEL_INTERMISSION_GAME_STATE = \org\allbinary\game\state\GameStateFactory::getInstance_0()->createGameState_1('START_LEVEL_INTERMISSION_GAME_STATE');
        $this->WAIT_LEVEL_INTERMISSION_GAME_STATE = \org\allbinary\game\state\GameStateFactory::getInstance_0()->createGameState_1('WAIT_LEVEL_INTERMISSION_GAME_STATE');
        $this->SHOW_RESULTS_LEVEL_INTERMISSION_GAME_STATE = \org\allbinary\game\state\GameStateFactory::getInstance_0()->createGameState_1('SHOW_RESULTS_LEVEL_INTERMISSION_GAME_STATE');
        $this->SHOW_HIGH_SCORE_LEVEL_INTERMISSION_GAME_STATE = \org\allbinary\game\state\GameStateFactory::getInstance_0()->createGameState_1('SHOW_HIGH_SCORE_LEVEL_INTERMISSION_GAME_STATE');
        return $this;
    }

    public function jinit_IntermissionFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_IntermissionFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\game\IntermissionFactory::jclinit();

