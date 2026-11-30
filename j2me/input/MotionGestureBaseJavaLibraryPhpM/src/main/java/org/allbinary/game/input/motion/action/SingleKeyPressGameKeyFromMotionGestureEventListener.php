<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input\motion\action;

class SingleKeyPressGameKeyFromMotionGestureEventListener extends \org\allbinary\game\input\CompleteMotionGestureInputEventListener {
    public $logUtil = null;
    public static $jci_SingleKeyPressGameKeyFromMotionGestureEventListener = false;

    public static function jclinit() {
        if (self::$jci_SingleKeyPressGameKeyFromMotionGestureEventListener) {
            return;
        }
        self::$jci_SingleKeyPressGameKeyFromMotionGestureEventListener = true;
    }

    public function initFields_SingleKeyPressGameKeyFromMotionGestureEventListener() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }

    public function jinit_SingleKeyPressGameKeyFromMotionGestureEventListener_0() {
        $this->jinit_CompleteMotionGestureInputEventListener_0();
        $this->initFields_SingleKeyPressGameKeyFromMotionGestureEventListener();
        return $this;
    }
    public function onEvent_1($eventObject) {
        \org\allbinary\logic\communication\log\ForcedLogUtil::log_2(\org\allbinary\logic\util\event\EventStrings::getInstance_0()->PERFORMANCE_MESSAGE, $this);
    }
    public function onCompleteMotionGestureInputEvent_1($completeMotionGestureInputEvent) {
        try {
            $gameKeyCompleteMotionGestureInputEvent = $completeMotionGestureInputEvent;
            $gameKeyEvent = $gameKeyCompleteMotionGestureInputEvent->getGameKeyEvent_0();
            \org\allbinary\game\input\event\PressGameKeyEventHandler::getInstance_0()->fireEvent_1($gameKeyEvent);
        } catch (\Throwable $jxN68849) {
            $jcN68849 = \JR::caught($jxN68849);
            if (($jcN68849 instanceof \java\lang\Exception)) {
                $e = $jcN68849;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $this->logUtil->put_4($commonStrings->EXCEPTION, $this, 'onCompleteMotionGestureInputEvent', $e);
            } else {
                throw $jxN68849;
            }
        }
    }
}

\org\allbinary\game\input\motion\action\SingleKeyPressGameKeyFromMotionGestureEventListener::jclinit();

