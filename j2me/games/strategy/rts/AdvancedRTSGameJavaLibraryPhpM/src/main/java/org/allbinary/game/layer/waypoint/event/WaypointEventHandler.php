<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\waypoint\event;

class WaypointEventHandler extends \org\allbinary\logic\util\event\handler\BasicEventHandler {
    public static $jci_WaypointEventHandler = false;

    public static function jclinit() {
        if (self::$jci_WaypointEventHandler) {
            return;
        }
        self::$jci_WaypointEventHandler = true;
    }

    public function initFields_WaypointEventHandler() {
        return $this;
    }
    public function jinit_WaypointEventHandler_0() {
        $this->jinit_BasicEventHandler_0();
        $this->initFields_WaypointEventHandler();
        return $this;
    }
    public function process_2($eventObject, $eventListenerInterface) {
        $waypointEventListenerInterface = ($eventListenerInterface);
        $waypointEventListenerInterface->onWaypointEvent_1($eventObject);
    }
}

\org\allbinary\game\layer\waypoint\event\WaypointEventHandler::jclinit();

