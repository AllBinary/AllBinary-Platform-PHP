<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\tracking;

class TrackingEventHandler extends \org\allbinary\logic\util\event\handler\BasicEventHandler {
    public static $jci_TrackingEventHandler = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_TrackingEventHandler) {
            return;
        }
        self::$jci_TrackingEventHandler = true;
        self::$instance = (new \org\allbinary\game\tracking\TrackingEventHandler())->jinit_TrackingEventHandler_0();
    }

    public function initFields_TrackingEventHandler() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_TrackingEventHandler_0() {
        $this->jinit_BasicEventHandler_0();
        $this->initFields_TrackingEventHandler();
        return $this;
    }
    public function process_2($eventObject, $eventListenerInterface) {
        $trackingEventListenerInterface = $eventListenerInterface;
        $trackingEventListenerInterface->onMovement_1($eventObject);
    }
}

\org\allbinary\game\tracking\TrackingEventHandler::jclinit();

