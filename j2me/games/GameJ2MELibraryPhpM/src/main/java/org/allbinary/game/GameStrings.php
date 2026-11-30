<?php
// Generated Code Do Not Modify
namespace org\allbinary\game;

class GameStrings extends \java\lang\Object_ {
    public $PROCESS_TICK = null;
    public $ON_GAME_INITIALIZED = null;
    public $UPDATESURFACE = null;
    public $ON_SET_DISPLAYABLE = null;
    public $UNPAUSE = null;
    public $TOGGLE_MENU = null;
    public $SET_GAME_OVER = null;
    public $GAME_STATE = null;
    public $SET_GAME_STATE = null;
    public $STOP_GAME_CANVAS_RUNNABLE_INTERFACE = null;
    public static $jci_GameStrings = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_GameStrings) {
            return;
        }
        self::$jci_GameStrings = true;
        self::$instance = (new \org\allbinary\game\GameStrings())->jinit_GameStrings_0();
    }

    public function initFields_GameStrings() {
        $this->PROCESS_TICK = 'processTick';
        $this->ON_GAME_INITIALIZED = 'onGameInitialized';
        $this->UPDATESURFACE = 'updateSurface';
        $this->ON_SET_DISPLAYABLE = 'onSetDisplayable';
        $this->UNPAUSE = 'unPause';
        $this->TOGGLE_MENU = 'toggleMenu';
        $this->SET_GAME_OVER = 'setGameOver';
        $this->GAME_STATE = 'Game State: ';
        $this->SET_GAME_STATE = 'setGameState';
        $this->STOP_GAME_CANVAS_RUNNABLE_INTERFACE = 'stopGameCanvasRunnableInterface';
        return $this;
    }

    public function jinit_GameStrings_0() {
        $this->jinit_Object_0();
        $this->initFields_GameStrings();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\game\GameStrings::jclinit();

