<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\waypoint\event;

class WaypointEventHandlerFactory extends \java\lang\Object_ {
    public static $jci_WaypointEventHandlerFactory = false;
    public static $eventHandlerArray = null;

    public static function jclinit() {
        if (self::$jci_WaypointEventHandlerFactory) {
            return;
        }
        self::$jci_WaypointEventHandlerFactory = true;
        self::$eventHandlerArray = \JR::arr([(new \org\allbinary\game\layer\waypoint\event\WaypointEventHandler())->jinit_WaypointEventHandler_0(), (new \org\allbinary\game\layer\waypoint\event\WaypointEventHandler())->jinit_WaypointEventHandler_0(), (new \org\allbinary\game\layer\waypoint\event\WaypointEventHandler())->jinit_WaypointEventHandler_0(), (new \org\allbinary\game\layer\waypoint\event\WaypointEventHandler())->jinit_WaypointEventHandler_0(), (new \org\allbinary\game\layer\waypoint\event\WaypointEventHandler())->jinit_WaypointEventHandler_0(), (new \org\allbinary\game\layer\waypoint\event\WaypointEventHandler())->jinit_WaypointEventHandler_0(), (new \org\allbinary\game\layer\waypoint\event\WaypointEventHandler())->jinit_WaypointEventHandler_0(), (new \org\allbinary\game\layer\waypoint\event\WaypointEventHandler())->jinit_WaypointEventHandler_0(), (new \org\allbinary\game\layer\waypoint\event\WaypointEventHandler())->jinit_WaypointEventHandler_0(), (new \org\allbinary\game\layer\waypoint\event\WaypointEventHandler())->jinit_WaypointEventHandler_0()]);
    }

    public function initFields_WaypointEventHandlerFactory() {
        return $this;
    }

    public function jinit_WaypointEventHandlerFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_WaypointEventHandlerFactory();
        return $this;
    }
    public static function getInstance_1($groupInterface) {
        $groupId = $groupInterface->getGroupId_0();
        return self::$eventHandlerArray[$groupId];
    }
    public static function removeAll_0() {
        $index = \JR::i32(\count(self::$eventHandlerArray) - 1);
        for (; ($index >= 0); $index = \JR::i32($index - 1)) {
            self::$eventHandlerArray[$index]->removeAllListeners_0();
        }
    }
}

\org\allbinary\game\layer\waypoint\event\WaypointEventHandlerFactory::jclinit();

