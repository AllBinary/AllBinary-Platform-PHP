<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\motion\gesture\observer;

class ScrolledMotionGesturesHandler extends \org\allbinary\logic\util\event\handler\BasicEventHandler {
    public static $jci_ScrolledMotionGesturesHandler = false;
    public static $SINGLETON = null;

    public static function jclinit() {
        if (self::$jci_ScrolledMotionGesturesHandler) {
            return;
        }
        self::$jci_ScrolledMotionGesturesHandler = true;
        self::$SINGLETON = (new \org\allbinary\input\motion\gesture\observer\ScrolledMotionGesturesHandler())->jinit_ScrolledMotionGesturesHandler_0();
    }

    public function initFields_ScrolledMotionGesturesHandler() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$SINGLETON;
    }
    public function jinit_ScrolledMotionGesturesHandler_0() {
        $this->jinit_BasicEventHandler_0();
        $this->initFields_ScrolledMotionGesturesHandler();
        return $this;
    }
    public function process_2($eventObject, $eventListenerInterface) {
        $baseMotionGestureEventListener = $eventListenerInterface;
        $baseMotionGestureEventListener->onScrolledMotionGestureEvent_1($eventObject);
    }
}

\org\allbinary\input\motion\gesture\observer\ScrolledMotionGesturesHandler::jclinit();

