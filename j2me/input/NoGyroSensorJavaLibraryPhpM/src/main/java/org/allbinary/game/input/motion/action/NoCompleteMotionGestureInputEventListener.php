<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input\motion\action;

class NoCompleteMotionGestureInputEventListener extends \java\lang\Object_ implements \org\allbinary\game\input\CompleteMotionGestureInputEventListenerInterface {
    public static $jci_NoCompleteMotionGestureInputEventListener = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_NoCompleteMotionGestureInputEventListener) {
            return;
        }
        self::$jci_NoCompleteMotionGestureInputEventListener = true;
        self::$instance = (new \org\allbinary\game\input\motion\action\NoCompleteMotionGestureInputEventListener())->jinit_NoCompleteMotionGestureInputEventListener_0();
    }

    public function initFields_NoCompleteMotionGestureInputEventListener() {
        return $this;
    }
    public function jinit_NoCompleteMotionGestureInputEventListener_0() {
        $this->jinit_Object_0();
        $this->initFields_NoCompleteMotionGestureInputEventListener();
        return $this;
    }
    public function onEvent_1($eventObject) {
        \org\allbinary\logic\communication\log\ForcedLogUtil::log_2(\org\allbinary\logic\util\event\EventStrings::getInstance_0()->PERFORMANCE_MESSAGE, $this);
    }
    public function onCompleteMotionGestureInputEvent_1($completeMotionGestureInputEvent) {
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\game\input\motion\action\NoCompleteMotionGestureInputEventListener::jclinit();

