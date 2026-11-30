<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer;

class NullPathFindingLayer extends \java\lang\Object_ implements \org\allbinary\game\layer\PathFindingLayerInterface {
    public static $jci_NullPathFindingLayer = false;
    public static $NULL_PATH_FINDING_LAYER = null;

    public static function jclinit() {
        if (self::$jci_NullPathFindingLayer) {
            return;
        }
        self::$jci_NullPathFindingLayer = true;
        self::$NULL_PATH_FINDING_LAYER = (new \org\allbinary\game\layer\NullPathFindingLayer())->jinit_NullPathFindingLayer_0();
    }

    public function initFields_NullPathFindingLayer() {
        return $this;
    }

    public function jinit_NullPathFindingLayer_0() {
        $this->jinit_Object_0();
        $this->initFields_NullPathFindingLayer();
        return $this;
    }
    public function getName_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function getEndGeographicMapCellPositionList_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function shouldHandleStartSameAsEnd_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function getGeographicMapCellPositionArea_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function getHudPaintable_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function handleCost_1($ownerLayer) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function getParentLayer_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function getRTSLayer2LogHelper_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function setTarget_1($targetGameLayer) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function init_2($geographicMapCellHistory, $geographicMapCellPositionBasicArrayList) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function getMoveOutOfBuildAreaPath_1($geographicMapCellPosition) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function setClosestGeographicMapCellHistory_1($pathsList) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function teleportTo_1($geographicMapCellPosition) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function setLoad_1($resource) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function getSurroundingGeographicMapCellPositionList_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function isSelected_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function shouldAddWaypointFromBuilding_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function isShowMoreCaptionStates_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function trackTo_1($reason) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function trackToDXY_2($dx, $dy) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function buildingChase_2($allbinaryLayer, $cellPosition) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function getTrackingEvent_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function allStop_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function isWaypointListEmptyOrOnlyTargets_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function getCurrentGeographicMapCellPosition_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function getTopLeftGeographicMapCellPosition_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function getCaptionAnimationHelper_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function getWaypointBehavior_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function getWaypointLogHelper_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function getWaypoint2LogHelper_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function getWaypointRunnableLogHelper_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function getGroupInterface_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function isDestroyed_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function getSourceId_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
}

\org\allbinary\game\layer\NullPathFindingLayer::jclinit();

