<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\waypoint;

class Waypoint2LogHelper extends \java\lang\Object_ {
    public static $jci_Waypoint2LogHelper = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_Waypoint2LogHelper) {
            return;
        }
        self::$jci_Waypoint2LogHelper = true;
        self::$instance = (new \org\allbinary\game\layer\waypoint\Waypoint2LogHelper())->jinit_Waypoint2LogHelper_0();
    }

    public function initFields_Waypoint2LogHelper() {
        return $this;
    }

    public function jinit_Waypoint2LogHelper_0() {
        $this->jinit_Object_0();
        $this->initFields_Waypoint2LogHelper();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function initRange_3($associatedAdvancedRTSGameLayer, $closeRange, $sensorRange) {
    }
    public function processPossibleTarget_6($associatedAdvancedRTSGameLayer, $unitWaypointBehavior2, $layerInterface, $anotherTargetDistance, $isShorterThanCurrentTargetDistance, $isCurrentTargetDestroyed) {
    }
    public function processSetTarget_4($associatedAdvancedRTSGameLayer, $unitWaypointBehavior2, $layerInterface, $anotherTargetDistance) {
    }
    public function processPossibleTargetCloser_4($associatedAdvancedRTSGameLayer, $unitWaypointBehavior2, $layerInterface, $anotherTargetDistance) {
    }
    public function setTarget_4($associatedAdvancedRTSGameLayer, $unitWaypointBehavior2, $layerInterface, $anotherTargetDistance) {
    }
    public function setTargetPath_1($associatedAdvancedRTSGameLayer) {
    }
    public function setTargetPathIgnoreNewPath_2($associatedAdvancedRTSGameLayer, $unitWaypointBehavior2) {
    }
    public function processWaypoint_4($associatedAdvancedRTSGameLayer, $unitWaypointBehavior2, $targetLayer, $size) {
    }
    public function processWaypointTracked_2($associatedAdvancedRTSGameLayer, $unitWaypointBehavior2) {
    }
    public function processWaypointTrackedVisit_2($associatedAdvancedRTSGameLayer, $geographicMapCellPosition) {
    }
    public function processWaypointTrackedWithoutProgress_2($associatedAdvancedRTSGameLayer, $reason) {
    }
    public function wander_1($associatedAdvancedRTSGameLayer) {
    }
    public function targetDestroyed_1($associatedAdvancedRTSGameLayer) {
    }
    public function processTargeting_3($associatedAdvancedRTSGameLayer, $dx, $dy) {
    }
    public function processTargetingNonWayPoint_3($associatedAdvancedRTSGameLayer, $dx, $dy) {
    }
    public function removeWaypoint_4($associatedAdvancedRTSGameLayer, $unitWaypointBehavior2, $waypointLayer, $reason) {
    }
    public function removeWaypointList_3($associatedAdvancedRTSGameLayer, $unitWaypointBehavior2, $list) {
    }
    public function removeWaypointClear_1($associatedAdvancedRTSGameLayer) {
    }
    public function clearTarget_1($associatedAdvancedRTSGameLayer) {
    }
    public function addWaypointFromUser_2($associatedAdvancedRTSGameLayer, $advancedRTSGameLayer) {
    }
    public function targetMovedSoRetarget_1($associatedAdvancedRTSGameLayer) {
    }
}

\org\allbinary\game\layer\waypoint\Waypoint2LogHelper::jclinit();

