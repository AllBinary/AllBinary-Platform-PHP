<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer;

class RTSLayerLogHelper extends \java\lang\Object_ {
    public static $jci_RTSLayerLogHelper = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_RTSLayerLogHelper) {
            return;
        }
        self::$jci_RTSLayerLogHelper = true;
        self::$instance = (new \org\allbinary\game\layer\RTSLayerLogHelper())->jinit_RTSLayerLogHelper_0();
    }

    public function initFields_RTSLayerLogHelper() {
        return $this;
    }

    public function jinit_RTSLayerLogHelper_0() {
        $this->jinit_Object_0();
        $this->initFields_RTSLayerLogHelper();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function setClosestGeographicMapCellHistory_2($associatedAdvancedRTSGameLayer, $pathsList) {
    }
    public function trackTo_5($associatedAdvancedRTSGameLayer, $nextUnvisitedPathGeographicMapCellPosition, $dx, $dy, $reason) {
    }
    public function turnTo_8($associatedAdvancedRTSGameLayer, $dx, $dy, $angleInfo, $angle, $movementAngle, $evading, $targetAngle) {
    }
    public function doneMoving_1($associatedAdvancedRTSGameLayer) {
    }
    public function closeEnough_1($associatedAdvancedRTSGameLayer) {
    }
    public function movingLeft_1($associatedAdvancedRTSGameLayer) {
    }
    public function movingRight_1($associatedAdvancedRTSGameLayer) {
    }
    public function movingUp_1($associatedAdvancedRTSGameLayer) {
    }
    public function movingDown_1($associatedAdvancedRTSGameLayer) {
    }
    public function currentMoveEnded_1($associatedAdvancedRTSGameLayer) {
    }
    public function evade_1($associatedAdvancedRTSGameLayer) {
    }
    public function rotateLeft_1($associatedAdvancedRTSGameLayer) {
    }
    public function rotateRight_1($associatedAdvancedRTSGameLayer) {
    }
    public function handle_2($associatedAdvancedRTSGameLayer, $movementAngle) {
    }
    public function noRotation_1($associatedAdvancedRTSGameLayer) {
    }
    public function notOnPath_4($associatedAdvancedRTSGameLayer, $geographicMapCellHistory, $currentGeographicMapCellPosition, $pathList) {
    }
}

\org\allbinary\game\layer\RTSLayerLogHelper::jclinit();

