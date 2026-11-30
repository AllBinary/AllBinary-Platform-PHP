<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\motion\gesture\observer;

class MovedMotionGesturesHandler extends \org\allbinary\logic\util\event\handler\BasicEventHandler {
    public static $jci_MovedMotionGesturesHandler = false;
    public static $SINGLETON = null;

    public static function jclinit() {
        if (self::$jci_MovedMotionGesturesHandler) {
            return;
        }
        self::$jci_MovedMotionGesturesHandler = true;
        self::$SINGLETON = (new \org\allbinary\input\motion\gesture\observer\MovedMotionGesturesHandler())->jinit_MovedMotionGesturesHandler_0();
    }

    public function initFields_MovedMotionGesturesHandler() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$SINGLETON;
    }
    public function jinit_MovedMotionGesturesHandler_0() {
        $this->jinit_BasicEventHandler_0();
        $this->initFields_MovedMotionGesturesHandler();
        return $this;
    }
    public function process_2($eventObject, $eventListenerInterface) {
        $baseMotionGestureEventListener = $eventListenerInterface;
        $baseMotionGestureEventListener->onMotionGestureEvent_1($eventObject);
    }
}

\org\allbinary\input\motion\gesture\observer\MovedMotionGesturesHandler::jclinit();

