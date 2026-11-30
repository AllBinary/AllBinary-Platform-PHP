<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input\motion\action;

class GameKeyCompleteMotionGestureInputEvent extends \org\allbinary\game\input\CompleteMotionGestureInputEvent implements \org\allbinary\game\input\GameKeyEventSourceInterface {
    public $gameKey = null;
    public $gameKeyEvent = null;
    public static $jci_GameKeyCompleteMotionGestureInputEvent = false;

    public static function jclinit() {
        if (self::$jci_GameKeyCompleteMotionGestureInputEvent) {
            return;
        }
        self::$jci_GameKeyCompleteMotionGestureInputEvent = true;
    }

    public function initFields_GameKeyCompleteMotionGestureInputEvent() {
        $this->gameKey = \org\allbinary\game\input\GameKey::$NULL_GAME_KEY;
        $this->gameKeyEvent = \org\allbinary\game\input\event\GameKeyEvent::$NONE;
        return $this;
    }
    public function jinit_GameKeyCompleteMotionGestureInputEvent_3($name, $motionGestureInput, $inputToGameKeyMapping) {
        $this->jinit_CompleteMotionGestureInputEvent_2($name, $motionGestureInput);
        $this->initFields_GameKeyCompleteMotionGestureInputEvent();
        return $this;
    }
    public function getSourceId_0() {
        return 0;
    }
    public function update_0() {
    }
    public function setGameKeyEvent_1($gameKeyEvent) {
        $this->gameKeyEvent = $gameKeyEvent;
    }
    public function getGameKeyEvent_0() {
        return $this->gameKeyEvent;
    }
    public function setGameKey_1($gameKey) {
        $this->gameKey = $gameKey;
    }
    public function getGameKey_0() {
        return $this->gameKey;
    }
}

\org\allbinary\game\input\motion\action\GameKeyCompleteMotionGestureInputEvent::jclinit();

