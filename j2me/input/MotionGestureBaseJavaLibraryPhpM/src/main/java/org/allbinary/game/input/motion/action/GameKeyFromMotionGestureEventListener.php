<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input\motion\action;

class GameKeyFromMotionGestureEventListener extends \org\allbinary\game\input\CompleteMotionGestureInputEventListener {
    public $logUtil = null;
    public $previousGameKeyEvent = null;
    public static $jci_GameKeyFromMotionGestureEventListener = false;

    public static function jclinit() {
        if (self::$jci_GameKeyFromMotionGestureEventListener) {
            return;
        }
        self::$jci_GameKeyFromMotionGestureEventListener = true;
    }

    public function initFields_GameKeyFromMotionGestureEventListener() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->previousGameKeyEvent = \org\allbinary\game\input\event\GameKeyEvent::$NONE;
        return $this;
    }

    public function jinit_GameKeyFromMotionGestureEventListener_0() {
        $this->jinit_CompleteMotionGestureInputEventListener_0();
        $this->initFields_GameKeyFromMotionGestureEventListener();
        return $this;
    }
    public function onEvent_1($eventObject) {
        \org\allbinary\logic\communication\log\ForcedLogUtil::log_2(\org\allbinary\logic\util\event\EventStrings::getInstance_0()->PERFORMANCE_MESSAGE, $this);
    }
    public function onCompleteMotionGestureInputEvent_1($completeMotionGestureInputEvent) {
        try {
            $gameKeyCompleteMotionGestureInputEvent = $completeMotionGestureInputEvent;
            $gameKeyEvent = $gameKeyCompleteMotionGestureInputEvent->getGameKeyEvent_0();
            if (($gameKeyEvent !== $this->previousGameKeyEvent)) {
                if ((!\JR::same($this->previousGameKeyEvent, \org\allbinary\game\input\event\GameKeyEvent::$NONE))) {
                    \org\allbinary\game\input\event\UpGameKeyEventHandler::getInstance_0()->fireEvent_1($this->previousGameKeyEvent);
                }
                $this->previousGameKeyEvent = $gameKeyEvent;
                if ((($gameKeyEvent !== null) && (!\JR::same($gameKeyEvent, \org\allbinary\game\input\event\GameKeyEvent::$NONE)))) {
                    \org\allbinary\game\input\event\DownGameKeyEventHandler::getInstance_0()->fireEvent_1($gameKeyEvent);
                }
            }
        } catch (\Throwable $jxN69230) {
            $jcN69230 = \JR::caught($jxN69230);
            if (($jcN69230 instanceof \java\lang\Exception)) {
                $e = $jcN69230;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $this->logUtil->put_4($commonStrings->EXCEPTION, $this, 'onCompleteMotionGestureInputEvent', $e);
            } else {
                throw $jxN69230;
            }
        }
    }
}

\org\allbinary\game\input\motion\action\GameKeyFromMotionGestureEventListener::jclinit();

