<?php
// Generated Code Do Not Modify
namespace org\allbinary\bounds\event;

class BoundsChangeEventHandler extends \org\allbinary\logic\util\event\handler\BasicEventHandler {
    public static $jci_BoundsChangeEventHandler = false;
    public static $SINGLETON = null;

    public static function jclinit() {
        if (self::$jci_BoundsChangeEventHandler) {
            return;
        }
        self::$jci_BoundsChangeEventHandler = true;
        self::$SINGLETON = (new \org\allbinary\bounds\event\BoundsChangeEventHandler())->jinit_BoundsChangeEventHandler_0();
    }

    public function initFields_BoundsChangeEventHandler() {
        return $this;
    }
    public function jinit_BoundsChangeEventHandler_0() {
        $this->jinit_BasicEventHandler_0();
        $this->initFields_BoundsChangeEventHandler();
        return $this;
    }
    public static function getInstance_0() {
        return self::$SINGLETON;
    }
    public function process_2($eventObject, $eventListenerInterface) {
        $boundsChangeEventListener = $eventListenerInterface;
        $boundsChangeEventListener->onBoundsChangeEvent_1($eventObject);
    }
}

\org\allbinary\bounds\event\BoundsChangeEventHandler::jclinit();

