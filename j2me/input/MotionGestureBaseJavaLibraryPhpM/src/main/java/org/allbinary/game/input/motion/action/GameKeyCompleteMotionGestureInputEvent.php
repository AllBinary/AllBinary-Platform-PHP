<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input\motion\action;

class GameKeyCompleteMotionGestureInputEvent extends \org\allbinary\game\input\CompleteMotionGestureInputEvent implements \org\allbinary\game\input\GameKeyEventSourceInterface {
    public $gameKeyEventFactory = null;
    public $SOURCE_ID = 0;
    public $gameKey = null;
    public $gameKeyEvent = null;
    public $inputToGameKeyMapping = null;
    public static $jci_GameKeyCompleteMotionGestureInputEvent = false;

    public static function jclinit() {
        if (self::$jci_GameKeyCompleteMotionGestureInputEvent) {
            return;
        }
        self::$jci_GameKeyCompleteMotionGestureInputEvent = true;
    }

    public function initFields_GameKeyCompleteMotionGestureInputEvent() {
        $this->gameKeyEventFactory = \org\allbinary\game\input\event\GameKeyEventFactory::getInstance_0();
        $this->SOURCE_ID = $this->gameKeyEventFactory->MOTION_GESTURE_SOURCE_ID;
        $this->gameKey = \org\allbinary\game\input\GameKey::$NULL_GAME_KEY;
        $this->gameKeyEvent = \org\allbinary\game\input\event\GameKeyEvent::$NONE;
        return $this;
    }
    public function jinit_GameKeyCompleteMotionGestureInputEvent_3($name, $motionGestureInput, $inputToGameKeyMapping) {
        $this->jinit_CompleteMotionGestureInputEvent_2($name, $motionGestureInput);
        $this->initFields_GameKeyCompleteMotionGestureInputEvent();
        $this->inputToGameKeyMapping = $inputToGameKeyMapping;
        \org\allbinary\game\input\motion\action\GameKeyCompleteMotionGestureInputEventFactory::getInstance_0()->add_1($this);
        $this->update_0();
        return $this;
    }
    public function getSourceId_0() {
        return $this->SOURCE_ID;
    }
    public function update_0() {
        try {
            $this->setGameKey_1($this->inputToGameKeyMapping->getInstance_1($this->getMotionGestureInput_0()->getId_0()));
            $this->setGameKeyEvent_1($this->gameKeyEventFactory->getInstanceForInput_2($this, $this->getGameKey_0()));
        } catch (\Throwable $jxN68480) {
            $jcN68480 = \JR::caught($jxN68480);
            if (($jcN68480 instanceof \java\lang\Exception)) {
                $e = $jcN68480;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $this->logUtil->put_4($commonStrings->EXCEPTION, $this, $commonStrings->UPDATE, $e);
            } else {
                throw $jxN68480;
            }
        }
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

