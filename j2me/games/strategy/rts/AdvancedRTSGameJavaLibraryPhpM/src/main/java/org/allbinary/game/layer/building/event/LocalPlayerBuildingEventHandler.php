<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\building\event;

class LocalPlayerBuildingEventHandler extends \org\allbinary\logic\util\event\handler\BasicEventHandler {
    public static $jci_LocalPlayerBuildingEventHandler = false;
    public static $eventHandler = null;

    public static function jclinit() {
        if (self::$jci_LocalPlayerBuildingEventHandler) {
            return;
        }
        self::$jci_LocalPlayerBuildingEventHandler = true;
        self::$eventHandler = (new \org\allbinary\game\layer\building\event\LocalPlayerBuildingEventHandler())->jinit_LocalPlayerBuildingEventHandler_0();
    }

    public function initFields_LocalPlayerBuildingEventHandler() {
        return $this;
    }
    public function jinit_LocalPlayerBuildingEventHandler_0() {
        $this->jinit_BasicEventHandler_0();
        $this->initFields_LocalPlayerBuildingEventHandler();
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

\org\allbinary\game\layer\building\event\LocalPlayerBuildingEventHandler::jclinit();

