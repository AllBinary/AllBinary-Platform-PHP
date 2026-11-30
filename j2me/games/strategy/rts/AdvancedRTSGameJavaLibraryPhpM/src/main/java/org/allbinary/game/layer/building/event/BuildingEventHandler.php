<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\building\event;

class BuildingEventHandler extends \org\allbinary\logic\util\event\handler\BasicEventHandler {
    public static $jci_BuildingEventHandler = false;
    public static $eventHandler = null;

    public static function jclinit() {
        if (self::$jci_BuildingEventHandler) {
            return;
        }
        self::$jci_BuildingEventHandler = true;
        self::$eventHandler = (new \org\allbinary\game\layer\building\event\BuildingEventHandler())->jinit_BuildingEventHandler_0();
    }

    public function initFields_BuildingEventHandler() {
        return $this;
    }
    public function jinit_BuildingEventHandler_0() {
        $this->jinit_BasicEventHandler_0();
        $this->initFields_BuildingEventHandler();
        return $this;
    }
    public static function getInstance_0() {
        return self::$eventHandler;
    }
    public function process_2($eventObject, $eventListenerInterface) {
        $buildingEventListenerInterface = ($eventListenerInterface);
        $buildingEventListenerInterface->onBuildingEvent_1($eventObject);
    }
}

\org\allbinary\game\layer\building\event\BuildingEventHandler::jclinit();

