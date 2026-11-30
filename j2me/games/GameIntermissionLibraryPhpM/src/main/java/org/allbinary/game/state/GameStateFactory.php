<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\state;

class GameStateFactory extends \java\lang\Object_ {
    public $index = 0;
    public $NO_GAME_STATE = null;
    public $PLAYING_GAME_STATE = null;
    public $SHOW_END_RESULT_GAME_STATE = null;
    public $SHOW_HIGH_SCORE_GAME_STATE = null;
    public static $jci_GameStateFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_GameStateFactory) {
            return;
        }
        self::$jci_GameStateFactory = true;
        self::$instance = \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT;
    }

    public function initFields_GameStateFactory() {
        $this->index = 0;
        $this->NO_GAME_STATE = $this->createGameState_1('NO_GAME_STATE');
        $this->PLAYING_GAME_STATE = $this->createGameState_1('PLAYING_GAME_STATE');
        $this->SHOW_END_RESULT_GAME_STATE = $this->createGameState_1('SHOW_END_RESULT_GAME_STATE');
        $this->SHOW_HIGH_SCORE_GAME_STATE = $this->createGameState_1('SHOW_HIGH_SCORE_GAME_STATE');
        return $this;
    }
    public static function getInstance_0() {
        if ((\JR::same(self::$instance, \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT))) {
            self::$instance = (new \org\allbinary\game\state\GameStateFactory())->jinit_GameStateFactory_0();
        }
        return self::$instance;
    }
    public function jinit_GameStateFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_GameStateFactory();
        return $this;
    }
    public function createGameState_1($name) {
        return (new \org\allbinary\game\state\GameState())->jinit_GameState_2($name, \JR::postInc($this->index, +1, 'INT'));
    }
}

\org\allbinary\game\state\GameStateFactory::jclinit();

