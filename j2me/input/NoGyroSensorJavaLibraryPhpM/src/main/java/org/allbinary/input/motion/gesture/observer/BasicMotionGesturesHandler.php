<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\motion\gesture\observer;

class BasicMotionGesturesHandler extends \org\allbinary\logic\util\event\handler\BasicEventHandler {
    public static $jci_BasicMotionGesturesHandler = false;
    public static $SINGLETON = null;

    public static function jclinit() {
        if (self::$jci_BasicMotionGesturesHandler) {
            return;
        }
        self::$jci_BasicMotionGesturesHandler = true;
        self::$SINGLETON = (new \org\allbinary\input\motion\gesture\observer\BasicMotionGesturesHandler())->jinit_BasicMotionGesturesHandler_0();
    }

    public function initFields_BasicMotionGesturesHandler() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$SINGLETON;
    }
    public function jinit_BasicMotionGesturesHandler_0() {
        $this->jinit_BasicEventHandler_0();
        $this->initFields_BasicMotionGesturesHandler();
        return $this;
    }
    public function process_2($eventObject, $eventListenerInterface) {
        $baseMotionGestureEventListener = $eventListenerInterface;
        $baseMotionGestureEventListener->onMotionGestureEvent_1($eventObject);
    }
}

\org\allbinary\input\motion\gesture\observer\BasicMotionGesturesHandler::jclinit();

