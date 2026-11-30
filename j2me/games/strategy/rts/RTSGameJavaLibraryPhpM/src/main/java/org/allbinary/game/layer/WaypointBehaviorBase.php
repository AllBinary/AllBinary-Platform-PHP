<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer;

class WaypointBehaviorBase extends \java\lang\Object_ implements \org\allbinary\game\tick\TickableInterface {
    public $ownedWaypointList = null;
    public $waypointOverridesAttacking = false;
    public $waypoint = null;
    public $steeringVisitorList = null;
    public static $jci_WaypointBehaviorBase = false;

    public static function jclinit() {
        if (self::$jci_WaypointBehaviorBase) {
            return;
        }
        self::$jci_WaypointBehaviorBase = true;
    }

    public function initFields_WaypointBehaviorBase() {
        $this->waypointOverridesAttacking = true;
        $this->waypoint = \org\allbinary\game\layer\waypoint\WaypointBase::$NULL_WAYPOINT_BASE;
        $this->steeringVisitorList = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $this;
    }
    public function jinit_WaypointBehaviorBase_0() {
        $this->jinit_Object_0();
        $this->initFields_WaypointBehaviorBase();
        $this->ownedWaypointList = (new \org\allbinary\util\BasicArrayListS())->jinit_BasicArrayListS_1(1);
        return $this;
    }
    public function getName_0() {
        return \JR::getClass($this)->getName_0();
    }
    public function isRunning_0() {
        return false;
    }
    public function processTick_1($allBinaryLayerManager) {
    }
    public function getOwnedWaypointList_0() {
        return $this->ownedWaypointList;
    }
    public function getWaypoint_0() {
        return $this->waypoint;
    }
    public function setWaypoint_1($waypoint) {
        $this->waypoint = $waypoint;
    }
    public function getSteeringVisitorList_0() {
        return $this->steeringVisitorList;
    }
    public function getMovementLogicAsString_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function isWaypointListEmptyOrOnlyTargets_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function isInSensorRange_2($layerInterface, $targetDistance) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function getCurrentTargetLayerInterface_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function getCurrentTargetingStateString_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function isTrackingWaypoint_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function getCurrentPathGeographicMapCellPosition_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function getCurrentGeographicMapCellHistory_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function isWaypointOverridesAttacking_0() {
        return $this->waypointOverridesAttacking;
    }
    public function getNextUnvisitedPathGeographicMapCellPosition_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function needToMove_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function setWaypointPathsList_1($waypointPathsList) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function getWaypointPathsList_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function setTarget_1($layerInterface) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function setTargetWithDistance_2($layerInterface, $anotherTargetDistance) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function clearTarget_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function updatePathOnTargetMove_1($reason) {
    }
}

\org\allbinary\game\layer\WaypointBehaviorBase::jclinit();

