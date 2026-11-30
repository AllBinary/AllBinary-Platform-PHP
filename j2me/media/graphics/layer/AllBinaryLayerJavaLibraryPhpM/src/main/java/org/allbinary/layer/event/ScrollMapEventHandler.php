<?php
// Generated Code Do Not Modify
namespace org\allbinary\layer\event;

class ScrollMapEventHandler extends \org\allbinary\logic\util\event\handler\BasicEventHandler {
    public static $jci_ScrollMapEventHandler = false;
    public static $SINGLETON = null;

    public static function jclinit() {
        if (self::$jci_ScrollMapEventHandler) {
            return;
        }
        self::$jci_ScrollMapEventHandler = true;
        self::$SINGLETON = (new \org\allbinary\layer\event\ScrollMapEventHandler())->jinit_ScrollMapEventHandler_0();
    }

    public function initFields_ScrollMapEventHandler() {
        return $this;
    }
    public function jinit_ScrollMapEventHandler_0() {
        $this->jinit_BasicEventHandler_0();
        $this->initFields_ScrollMapEventHandler();
        return $this;
    }
    public static function getInstance_0() {
        return self::$SINGLETON;
    }
    public function process_2($eventObject, $eventListenerInterface) {
        $scrollMapEventListenerInterface = ($eventListenerInterface);
        $scrollMapEventListenerInterface->onMoveEvent_1($eventObject);
    }
}

\org\allbinary\layer\event\ScrollMapEventHandler::jclinit();

