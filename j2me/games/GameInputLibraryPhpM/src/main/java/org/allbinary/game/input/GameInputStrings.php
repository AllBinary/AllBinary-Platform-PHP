<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input;

class GameInputStrings extends \java\lang\Object_ {
    public $PROCESS_INPUT = null;
    public $KEY_PRESSED = null;
    public $KEY_RELEASED = null;
    public $KEY_REPEATED = null;
    public $ON_PRESS_GAME_KEY = null;
    public $ON_DOWN_GAME_KEY = null;
    public $ON_UP_GAME_KEY = null;
    public $NO_KEY = null;
    public $ADD_KEY_EVENT = null;
    public $REMOVE_KEY_EVENT = null;
    public $STRAFE_LEFT = null;
    public $STRAFE_RIGHT = null;
    public $PROCESS_MOTION_INPUT = null;
    public $UDPATE_CURRENT_TOUCH_INPUT_FACTORY = null;
    public $ENABLE_PLAYER_GAME_INPUTS = null;
    public $ENABLE_PLAYER_GAME_INPUT = null;
    public static $jci_GameInputStrings = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_GameInputStrings) {
            return;
        }
        self::$jci_GameInputStrings = true;
        self::$instance = (new \org\allbinary\game\input\GameInputStrings())->jinit_GameInputStrings_0();
    }

    public function initFields_GameInputStrings() {
        $this->PROCESS_INPUT = 'processInput';
        $this->KEY_PRESSED = 'keyPressed';
        $this->KEY_RELEASED = 'keyReleased';
        $this->KEY_REPEATED = 'keyRepeated';
        $this->ON_PRESS_GAME_KEY = 'onPressGameKeyEvent';
        $this->ON_DOWN_GAME_KEY = 'onDownGameKeyEvent';
        $this->ON_UP_GAME_KEY = 'onUpGameKeyEvent';
        $this->NO_KEY = 'Key Code Not Mapped For Game: ';
        $this->ADD_KEY_EVENT = 'addGameKeyEvent';
        $this->REMOVE_KEY_EVENT = 'removeGameKeyEvent';
        $this->STRAFE_LEFT = 'strafeLeft';
        $this->STRAFE_RIGHT = 'strafeRight';
        $this->PROCESS_MOTION_INPUT = 'processMotionInput';
        $this->UDPATE_CURRENT_TOUCH_INPUT_FACTORY = 'updateCurrentTouchInputFactory';
        $this->ENABLE_PLAYER_GAME_INPUTS = 'Enabling PlayerGameInputs: ';
        $this->ENABLE_PLAYER_GAME_INPUT = 'Enabling PlayerGameInput: ';
        return $this;
    }

    public function jinit_GameInputStrings_0() {
        $this->jinit_Object_0();
        $this->initFields_GameInputStrings();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\game\input\GameInputStrings::jclinit();

