<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\waypoint;

class Waypoint2SelectedLogHelper extends \org\allbinary\game\layer\waypoint\Waypoint2LogHelper {
    public $logUtil = null;
    public $commonSeps = null;
    public $positionStrings = null;
    public $stringUtil = null;
    public $ENEMY_POSSIBLE_TARGET = null;
    public $CLOSE_RANGE = null;
    public $SENSOR_RANGE = null;
    public $ONLY_TARGETS = null;
    public $SHORTER_THAN_CURRENT_TARGET_DISTANCE = null;
    public $CURRENT_TARGET_DESTROYED = null;
    public $CURRENT_TARGET_NOT_AVAILABLE = null;
    public $PROCESS_POSSIBLE_TARGET = null;
    public static $jci_Waypoint2SelectedLogHelper = false;
    public static $instanceC = null;

    public static function jclinit() {
        if (self::$jci_Waypoint2SelectedLogHelper) {
            return;
        }
        self::$jci_Waypoint2SelectedLogHelper = true;
        self::$instanceC = (new \org\allbinary\game\layer\waypoint\Waypoint2SelectedLogHelper())->jinit_Waypoint2SelectedLogHelper_0();
    }

    public function initFields_Waypoint2SelectedLogHelper() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonSeps = \org\allbinary\string\CommonSeps::getInstance_0();
        $this->positionStrings = \org\allbinary\math\PositionStrings::getInstance_0();
        $this->stringUtil = \org\allbinary\logic\string\StringUtil::getInstance_0();
        $this->ENEMY_POSSIBLE_TARGET = ' Enemy Possible Target: ';
        $this->CLOSE_RANGE = 'closeRange: ';
        $this->SENSOR_RANGE = ' sensorRange: ';
        $this->ONLY_TARGETS = ' Only Targets: ';
        $this->SHORTER_THAN_CURRENT_TARGET_DISTANCE = ' isShorterThanCurrentTargetDistance: ';
        $this->CURRENT_TARGET_DESTROYED = ' isCurrentTargetDestroyed: ';
        $this->CURRENT_TARGET_NOT_AVAILABLE = ' isCurrentTargetNotAvailable: ';
        $this->PROCESS_POSSIBLE_TARGET = 'selected: processPossibleTarget1';
        return $this;
    }

    public function jinit_Waypoint2SelectedLogHelper_0() {
        $this->jinit_Waypoint2LogHelper_0();
        $this->initFields_Waypoint2SelectedLogHelper();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instanceC;
    }
    public function initRange_3($associatedAdvancedRTSGameLayer, $closeRange, $sensorRange) {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($associatedAdvancedRTSGameLayer->getName_0());
        $stringBuffer->append_1($this->CLOSE_RANGE);
        $stringBuffer->appendint_1($closeRange);
        $stringBuffer->append_1($this->SENSOR_RANGE);
        $stringBuffer->appendint_1($sensorRange);
        $this->logUtil->putF_3($stringBuffer->toString_0(), $this, 'selected: initRange');
    }
    public function processPossibleTarget_6($associatedAdvancedRTSGameLayer, $waypointBehaviorBase, $layerInterface, $anotherTargetDistance, $isShorterThanCurrentTargetDistance, $isCurrentTargetDestroyed) {
        if (($waypointBehaviorBase->isWaypointListEmptyOrOnlyTargets_0() && $waypointBehaviorBase->isInSensorRange_2($layerInterface, $anotherTargetDistance))) {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $stringBuffer->append_1($associatedAdvancedRTSGameLayer->getName_0());
            $stringBuffer->append_1($this->ONLY_TARGETS);
            $stringBuffer->appendboolean_1($waypointBehaviorBase->isWaypointListEmptyOrOnlyTargets_0());
            $stringBuffer->append_1($this->SHORTER_THAN_CURRENT_TARGET_DISTANCE);
            $stringBuffer->appendboolean_1($isShorterThanCurrentTargetDistance);
            $stringBuffer->append_1($this->CURRENT_TARGET_DESTROYED);
            $stringBuffer->appendboolean_1($isCurrentTargetDestroyed);
            $stringBuffer->append_1($this->CURRENT_TARGET_NOT_AVAILABLE);
            $stringBuffer->appendboolean_1((($waypointBehaviorBase->getCurrentTargetLayerInterface_0() === null)));
            $this->logUtil->putF_3($stringBuffer->toString_0(), $this, $this->PROCESS_POSSIBLE_TARGET);
        }
    }
    public function processSetTarget_4($associatedAdvancedRTSGameLayer, $waypointBehaviorBase, $layerInterface, $anotherTargetDistance) {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($associatedAdvancedRTSGameLayer->getName_0());
        $stringBuffer->append_1($this->commonSeps->SPACE);
        $stringBuffer->append_1($waypointBehaviorBase->getCurrentTargetingStateString_0());
        $stringBuffer->append_1($this->ENEMY_POSSIBLE_TARGET);
        $stringBuffer->append_1($layerInterface->getName_0());
        $stringBuffer->append_1(' anotherTargetDistance: ');
        $stringBuffer->appendint_1($anotherTargetDistance);
        $this->logUtil->putF_3($stringBuffer->toString_0(), $this, 'selected: processPossibleTarget2');
    }
    public function processPossibleTargetCloser_4($associatedAdvancedRTSGameLayer, $waypointBehaviorBase, $layerInterface, $anotherTargetDistance) {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($associatedAdvancedRTSGameLayer->getName_0());
        $stringBuffer->append_1($this->commonSeps->SPACE);
        $stringBuffer->append_1($waypointBehaviorBase->getCurrentTargetingStateString_0());
        $stringBuffer->append_1($this->ENEMY_POSSIBLE_TARGET);
        $stringBuffer->append_1($layerInterface->getName_0());
        $stringBuffer->append_1(' anotherTargetDistance: ');
        $stringBuffer->appendint_1($anotherTargetDistance);
        $this->logUtil->putF_3($stringBuffer->toString_0(), $this, 'selected: processPossibleTarget3');
    }
    public function setTarget_4($associatedAdvancedRTSGameLayer, $waypointBehaviorBase, $layerInterface, $anotherTargetDistance) {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($associatedAdvancedRTSGameLayer->getName_0());
        $stringBuffer->append_1($this->commonSeps->SPACE);
        $stringBuffer->append_1($waypointBehaviorBase->getName_0());
        $stringBuffer->append_1(' targeting: ');
        $stringBuffer->append_1($layerInterface->getName_0());
        $stringBuffer->append_1(' at: ');
        $stringBuffer->appendint_1($anotherTargetDistance);
        $stringBuffer->append_1(' instead of: ');
        $stringBuffer->append_1($waypointBehaviorBase->getCurrentTargetingStateString_0());
        $this->logUtil->putF_3($stringBuffer->toString_0(), $this, 'selected: setTarget');
    }
    public function setTargetPath_1($associatedAdvancedRTSGameLayer) {
        $this->logUtil->putF_3('Target Destroyed', $this, 'selected: setTargetPath');
    }
    public function setTargetPathIgnoreNewPath_2($associatedAdvancedRTSGameLayer, $waypointBehaviorBase) {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($associatedAdvancedRTSGameLayer->getName_0());
        $stringBuffer->append_1(' Set Path To Target: ');
        $stringBuffer->append_1($waypointBehaviorBase->getCurrentTargetLayerInterface_0()->getName_0());
        $stringBuffer->append_1($this->commonSeps->SPACE);
        $stringBuffer->append_1($this->stringUtil->toString_1($waypointBehaviorBase->getCurrentTargetLayerInterface_0()));
        $this->logUtil->putF_3($stringBuffer->toString_0(), $this, 'selected: setTargetPath');
    }
    public function processWaypoint_4($associatedAdvancedRTSGameLayer, $waypointBehaviorBase, $targetLayer, $size) {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($associatedAdvancedRTSGameLayer->getName_0());
        $stringBuffer->append_1(' Size: ');
        $stringBuffer->appendint_1($size);
        $stringBuffer->append_1(' Waypoint: ');
        $stringBuffer->append_1($targetLayer->getName_0());
        $stringBuffer->append_1(' Target: ');
        $stringBuffer->append_1($this->stringUtil->toString_1($waypointBehaviorBase->getCurrentTargetLayerInterface_0()));
        $stringBuffer->append_1(' isTrackingWaypoint: ');
        $stringBuffer->appendboolean_1($waypointBehaviorBase->isTrackingWaypoint_0());
        $stringBuffer->append_1(' WaypointOverridesAttacking: ');
        $stringBuffer->appendboolean_1($waypointBehaviorBase->isWaypointOverridesAttacking_0());
        $this->logUtil->putF_3($stringBuffer->toString_0(), $this, 'selected: processWaypoint');
    }
    public function processWaypointTracked_2($associatedAdvancedRTSGameLayer, $waypointBehaviorBase) {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($associatedAdvancedRTSGameLayer->getName_0());
        $stringBuffer->append_1(' currentPathGeographicMapCellPosition: ');
        $stringBuffer->append_1($this->stringUtil->toString_1($waypointBehaviorBase->getCurrentPathGeographicMapCellPosition_0()));
        $stringBuffer->append_1(' nextUnvisitedPathGeographicMapCellPosition: ');
        $stringBuffer->append_1($this->stringUtil->toString_1($waypointBehaviorBase->getNextUnvisitedPathGeographicMapCellPosition_0()));
        $stringBuffer->append_1(' Tracked: ');
        $stringBuffer->append_1($this->stringUtil->toString_1($waypointBehaviorBase->getCurrentGeographicMapCellHistory_0()->getTracked_0()));
        $this->logUtil->putF_3($stringBuffer->toString_0(), $this, 'selected: processWaypoint');
    }
    public function processWaypointTrackedVisit_2($associatedAdvancedRTSGameLayer, $geographicMapCellPosition) {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($associatedAdvancedRTSGameLayer->getName_0());
        $stringBuffer->append_1(' Visited: ');
        $stringBuffer->append_1($this->stringUtil->toString_1($geographicMapCellPosition));
        $this->logUtil->putF_3($stringBuffer->toString_0(), $this, 'selected: processWaypoint');
    }
    public function processWaypointTrackedWithoutProgress_2($associatedAdvancedRTSGameLayer, $reason) {
        $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($associatedAdvancedRTSGameLayer->getName_0())->append_1($reason)->toString_0(), $this, 'turnTo');
    }
    public function wander_1($associatedAdvancedRTSGameLayer) {
        $this->logUtil->putF_3($associatedAdvancedRTSGameLayer->getName_0(), $this, 'wander');
    }
    public function targetDestroyed_1($associatedAdvancedRTSGameLayer) {
        $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($associatedAdvancedRTSGameLayer->getName_0())->append_1(' Target Destroyed')->toString_0(), $this, 'selected: processTargeting');
    }
    public function processTargeting_3($associatedAdvancedRTSGameLayer, $dx, $dy) {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($associatedAdvancedRTSGameLayer->getName_0());
        $stringBuffer->append_1($this->commonSeps->SPACE);
        $stringBuffer->append_1($this->positionStrings->DX_LABEL);
        $stringBuffer->appendint_1($dx);
        $stringBuffer->append_1($this->commonSeps->SPACE);
        $stringBuffer->append_1($this->positionStrings->DY_LABEL);
        $stringBuffer->appendint_1($dy);
        $this->logUtil->putF_3($stringBuffer->toString_0(), $this, 'selected: processTargeting');
    }
    public function processTargetingNonWayPoint_3($associatedAdvancedRTSGameLayer, $dx, $dy) {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($associatedAdvancedRTSGameLayer->getName_0());
        $stringBuffer->append_1(' Targeting Non Waypoint ');
        $stringBuffer->append_1($this->positionStrings->DX_LABEL);
        $stringBuffer->appendint_1($dx);
        $stringBuffer->append_1($this->commonSeps->SPACE);
        $stringBuffer->append_1($this->positionStrings->DY_LABEL);
        $stringBuffer->appendint_1($dy);
        $this->logUtil->putF_3($stringBuffer->toString_0(), $this, 'selected: processTargeting');
    }
    public function removeWaypoint_4($associatedAdvancedRTSGameLayer, $unitWaypointBehavior2, $waypointLayer, $reason) {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($associatedAdvancedRTSGameLayer->getName_0());
        $stringBuffer->append_1($this->commonSeps->SPACE);
        $stringBuffer->append_1($unitWaypointBehavior2->getName_0());
        $stringBuffer->append_1(' remove: ');
        $stringBuffer->append_1($waypointLayer->getName_0());
        $stringBuffer->append_1(' because: ');
        $stringBuffer->append_1($reason);
        $this->logUtil->putF_3($stringBuffer->toString_0(), $this, 'selected: removeWaypoint');
    }
    public function removeWaypointList_3($associatedAdvancedRTSGameLayer, $unitWaypointBehavior2, $list) {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($associatedAdvancedRTSGameLayer->getName_0());
        $stringBuffer->append_1($this->commonSeps->SPACE);
        $stringBuffer->append_1($unitWaypointBehavior2->getName_0());
        $stringBuffer->append_1(' Waypoints: ');
        $stringBuffer->append_1($this->stringUtil->toString_1($list));
        $this->logUtil->putF_3($stringBuffer->toString_0(), $this, 'selected: removeWaypoint');
    }
    public function removeWaypointClear_1($associatedAdvancedRTSGameLayer) {
        $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($associatedAdvancedRTSGameLayer->getName_0())->append_1(' Clearing removed waypoint')->toString_0(), $this, 'selected: removeWaypoint');
    }
    public function clearTarget_1($associatedAdvancedRTSGameLayer) {
        $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($associatedAdvancedRTSGameLayer->getName_0())->append_1(' Cleared Target')->toString_0(), $this, 'selected: clearTarget');
    }
    public function addWaypointFromUser_2($associatedAdvancedRTSGameLayer, $advancedRTSGameLayer) {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($associatedAdvancedRTSGameLayer->getName_0());
        $stringBuffer->append_1(' Adding Waypoint to Selected: ');
        $stringBuffer->append_1($advancedRTSGameLayer->getName_0());
        if (($advancedRTSGameLayer->getParentLayer_0() !== null)) {
            $stringBuffer->append_1(' With Parent: ');
            $stringBuffer->append_1($advancedRTSGameLayer->getParentLayer_0()->getName_0());
        }
        $this->logUtil->putF_3($stringBuffer->toString_0(), $this, 'selected: onWaypointEvent');
    }
    public function targetMovedSoRetarget_1($associatedAdvancedRTSGameLayer) {
        $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($associatedAdvancedRTSGameLayer->getName_0())->append_1(' - target moved so retargeting')->toString_0(), $this, 'turnTo');
    }
}

\org\allbinary\game\layer\waypoint\Waypoint2SelectedLogHelper::jclinit();

