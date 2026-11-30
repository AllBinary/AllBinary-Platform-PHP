<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\waypoint;

class WaypointLogHelper extends \java\lang\Object_ {
    public static $jci_WaypointLogHelper = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_WaypointLogHelper) {
            return;
        }
        self::$jci_WaypointLogHelper = true;
        self::$instance = (new \org\allbinary\game\layer\waypoint\WaypointLogHelper())->jinit_WaypointLogHelper_0();
    }

    public function initFields_WaypointLogHelper() {
        return $this;
    }

    public function jinit_WaypointLogHelper_0() {
        $this->jinit_Object_0();
        $this->initFields_WaypointLogHelper();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function onWaypointEvent_2($associatedAdvancedRTSGameLayer, $advancedRTSGameLayer) {
    }
    public function addWaypointFromBuilding_2($associatedAdvancedRTSGameLayer, $advancedRTSGameLayer) {
    }
    public function addWaypointFromBuildingList_3($associatedAdvancedRTSGameLayer, $advancedRTSGameLayer, $list) {
    }
    public function insertWaypoint_4($associatedAdvancedRTSGameLayer, $index, $rtsLayer, $waypointName) {
    }
    public function insertWaypointList_5($associatedAdvancedRTSGameLayer, $index, $rtsLayer, $waypointName, $list) {
    }
    public function setRandomGeographicMapCellHistoryList_2($associatedAdvancedRTSGameLayer, $pathsList) {
    }
    public function moveAwayFromBuilding_1($associatedAdvancedRTSGameLayer) {
    }
    public function needToMove_2($associatedAdvancedRTSGameLayer, $unitWaypointBehavior) {
    }
    public function setRandomGeographicMapCellHistory_1($associatedAdvancedRTSGameLayer) {
    }
    public function setCurrentPathGeographicMapCellPosition_3($associatedAdvancedRTSGameLayer, $existingCurrentPathGeographicMapCellPosition, $currentPathGeographicMapCellPosition) {
    }
    public function setNextUnvisitedPathGeographicMapCellPosition_3($associatedAdvancedRTSGameLayer, $existingNextUnvisitedPathGeographicMapCellPosition, $nextUnvisitedPathGeographicMapCellPosition) {
    }
}

\org\allbinary\game\layer\waypoint\WaypointLogHelper::jclinit();

