<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\unit;

class UnitWaypointBehavior extends \org\allbinary\game\layer\WaypointBehaviorBase implements \org\allbinary\game\layer\waypoint\event\WaypointEventListenerInterface {
    public $commonSeps = null;
    public $unitWaypointStrings = null;
    public $longWeaponRange = 0;
    public $sensorAction = null;
    public $completeTimeDelayHelper = null;
    public $currentGeographicMapCellHistoryP = null;
    public $lastPathGeographicMapCellPosition = null;
    public $currentPathGeographicMapCellPosition = null;
    public $FAKE_WAYPOINT_LAYER = null;
    public $targetList = null;
    public $possibleTargetList = null;
    public $associatedAdvancedRTSGameLayer = null;
    public $moving = false;
    public $movingFromStopped = false;
    public $waypointPathsListP = null;
    public $currentTargetDistance = 0;
    public $currentTargetLayerInterfaceP = null;
    public $trackingWaypoint = false;
    public $repeatedToLong = null;
    public static $jci_UnitWaypointBehavior = false;

    public static function jclinit() {
        if (self::$jci_UnitWaypointBehavior) {
            return;
        }
        self::$jci_UnitWaypointBehavior = true;
    }

    public function initFields_UnitWaypointBehavior() {
        $this->commonSeps = \org\allbinary\string\CommonSeps::getInstance_0();
        $this->unitWaypointStrings = \org\allbinary\game\layer\unit\UnitWaypointStrings::getInstance_0();
        $this->longWeaponRange = 0;
        $this->sensorAction = \org\allbinary\game\layer\SensorActionFactory::getInstance_0()->ATTACK;
        $this->lastPathGeographicMapCellPosition = \org\allbinary\media\graphics\geography\map\SimpleGeographicMapCellPositionFactory::$NULL_GEOGRAPHIC_MAP_CELL_POSITION;
        $this->currentPathGeographicMapCellPosition = \org\allbinary\media\graphics\geography\map\SimpleGeographicMapCellPositionFactory::$NULL_GEOGRAPHIC_MAP_CELL_POSITION;
        $this->moving = false;
        $this->movingFromStopped = false;
        $this->waypointPathsListP = \org\allbinary\util\BasicArrayListUtil::getInstance_0()->getImmutableInstance_0();
        $this->currentTargetDistance = \java\lang\Integer::$MAX_VALUE;
        $this->currentTargetLayerInterfaceP = \org\allbinary\game\layer\special\CollidableDestroyableDamageableLayer::getNullInstance_0();
        $this->repeatedToLong = (new \org\allbinary\time\TimeDelayHelper())->jinit_TimeDelayHelper_1(22000);
        return $this;
    }
    public function jinit_UnitWaypointBehavior_2($associatedAdvancedRTSGameLayer, $fakeWaypoint) {
        $this->jinit_WaypointBehaviorBase_0();
        $this->initFields_UnitWaypointBehavior();
        $this->associatedAdvancedRTSGameLayer = $associatedAdvancedRTSGameLayer;
        $this->completeTimeDelayHelper = (new \org\allbinary\time\TimeDelayHelper())->jinit_TimeDelayHelper_1(30000);
        $this->targetList = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $this->possibleTargetList = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $this->setWaypointPathsList_1(\org\allbinary\util\BasicArrayListUtil::getInstance_0()->getImmutableInstance_0());
        $this->currentGeographicMapCellHistoryP = (new \org\allbinary\media\graphics\geography\map\GeographicMapCellHistory())->jinit_GeographicMapCellHistory_0();
        $this->FAKE_WAYPOINT_LAYER = $fakeWaypoint;
        return $this;
    }
    public function initRange_1($weaponRange) {
        $this->longWeaponRange = \JR::idiv($weaponRange, 2);
    }
    public function onEvent_1($eventObject) {
        \org\allbinary\logic\communication\log\ForcedLogUtil::log_2(\org\allbinary\logic\util\event\EventStrings::getInstance_0()->PERFORMANCE_MESSAGE, $this);
    }
    public function onWaypointEvent_1($event) {
        $advancedRTSGameLayer = $event->getRtsLayer_0();
        $this->associatedAdvancedRTSGameLayer->waypointLogHelperP->onWaypointEvent_2($this->associatedAdvancedRTSGameLayer, $advancedRTSGameLayer);
        if ($this->associatedAdvancedRTSGameLayer->isSelected_0()) {
            $this->addWaypointFromUser_1($advancedRTSGameLayer);
        } else if ($advancedRTSGameLayer->shouldAddWaypointFromBuilding_0()) {
            $this->addWaypointFromBuilding_1($advancedRTSGameLayer);
        }
    }
    public function addWaypointFromUser_1($advancedRTSGameLayer) {
    }
    public function addWaypointFromBuilding_1($advancedRTSGameLayer) {
        if (((\JR::same($advancedRTSGameLayer, \org\allbinary\game\input\form\PrimaryWaypointHelper::getInstance_0()->getWaypointLayer_0())) || (\JR::same($advancedRTSGameLayer->getParentLayer_0(), $this->associatedAdvancedRTSGameLayer->getParentLayer_0())))) {
            if ((!$this->targetList->contains_1($advancedRTSGameLayer))) {
                $this->associatedAdvancedRTSGameLayer->waypointLogHelperP->addWaypointFromBuilding_2($this->associatedAdvancedRTSGameLayer, $advancedRTSGameLayer);
                if ($advancedRTSGameLayer->isDestroyed_0()) {
                    throw \JR::t((new \java\lang\Exception())->jinit_Exception_1(('Trying to add a dead: ' . \JR::str($advancedRTSGameLayer))));
                }
                $this->targetList->add_1($advancedRTSGameLayer);
                $this->associatedAdvancedRTSGameLayer->waypointLogHelperP->addWaypointFromBuildingList_3($this->associatedAdvancedRTSGameLayer, $advancedRTSGameLayer, $this->targetList);
            }
        }
    }
    public function isWaypointListEmptyOrOnlyTargets_0() {
        return false;
    }
    public function insertWaypoint_2($index, $rtsLayer) {
        if ($this->canInsertWaypoint_2($index, $rtsLayer)) {
            $this->associatedAdvancedRTSGameLayer->waypointLogHelperP->insertWaypoint_4($this->associatedAdvancedRTSGameLayer, $index, $rtsLayer, $this->getName_0());
            if ($rtsLayer->isDestroyed_0()) {
                throw \JR::t((new \java\lang\Exception())->jinit_Exception_1(('Trying to add a dead: ' . \JR::str($rtsLayer))));
            }
            $this->targetList->addAt_2($index, $rtsLayer);
            $this->associatedAdvancedRTSGameLayer->waypointLogHelperP->insertWaypointList_5($this->associatedAdvancedRTSGameLayer, $index, $rtsLayer, $this->getName_0(), $this->targetList);
            return true;
        }
        return false;
    }
    public function move_0() {
        if ($this->isMoving_0()) {
            $this->setMovingFromStopped_1(false);
        } else {
            $this->setMovingFromStopped_1(true);
        }
        $this->setMoving_1(false);
    }
    public function setRandomGeographicMapCellHistory_1($pathsList) {
        $size = $pathsList->size_0();
        $this->associatedAdvancedRTSGameLayer->waypointLogHelperP->setRandomGeographicMapCellHistoryList_2($this->associatedAdvancedRTSGameLayer, $pathsList);
        if (($size > 0)) {
            $geographicMapCellPositionBasicArrayList = \org\allbinary\util\BasicArrayListUtil::getInstance_0()->getRandom_1($pathsList);
            $this->setGeographicMapCellHistoryPath_1($geographicMapCellPositionBasicArrayList);
        }
    }
    public function setGeographicMapCellHistoryPath_1($geographicMapCellPositionBasicArrayList) {
        $this->lastPathGeographicMapCellPosition = \org\allbinary\media\graphics\geography\map\SimpleGeographicMapCellPositionFactory::$NULL_GEOGRAPHIC_MAP_CELL_POSITION;
        if ($this->associatedAdvancedRTSGameLayer->showMoreCaptionStates) {
            $this->associatedAdvancedRTSGameLayer->getCaptionAnimationHelper_0()->update_2($this->unitWaypointStrings->PATHING, \org\allbinary\graphics\color\BasicColorFactory::getInstance_0()->GREEN);
        }
        $this->currentGeographicMapCellHistoryP->init_0();
        $this->associatedAdvancedRTSGameLayer->init_2($this->currentGeographicMapCellHistoryP, $geographicMapCellPositionBasicArrayList);
        $this->setTrackingWaypoint_1(true);
        $this->getCompleteTimeDelayHelper_0()->setStartTimeTNT_0();
    }
    public function canInsertWaypoint_2($index, $rtsLayer) {
        if (($this->targetList->size_0() > 4)) {
        } else if ($this->targetList->contains_1($rtsLayer)) {
        } else {
            return true;
        }
        return false;
    }
    public function addBuildingChase_2($allbinaryLayer, $cellPosition) {
    }
    public function moveAwayFromBuilding_1($buildingLayer) {
        $geographicMapCellPosition = $this->associatedAdvancedRTSGameLayer->getCurrentGeographicMapCellPosition_0();
        $list = $buildingLayer->geographicMapCellPositionAreaBase->getOccupyingGeographicMapCellPositionList_0();
        if ($list->contains_1($geographicMapCellPosition)) {
            if ($this->insertWaypoint_2(0, $this->FAKE_WAYPOINT_LAYER)) {
                $this->associatedAdvancedRTSGameLayer->waypointLogHelperP->moveAwayFromBuilding_1($this->associatedAdvancedRTSGameLayer);
                $this->setCurrentTargetLayerInterface_1($this->FAKE_WAYPOINT_LAYER);
                $pathsList = $buildingLayer->getMoveOutOfBuildAreaPath_1($geographicMapCellPosition);
                $this->associatedAdvancedRTSGameLayer->setClosestGeographicMapCellHistory_1($pathsList);
            }
        }
    }
    public function needToMove_0() {
        $this->associatedAdvancedRTSGameLayer->waypointLogHelperP->needToMove_2($this->associatedAdvancedRTSGameLayer, $this);
        if ((($this->isTrackingWaypoint_0() || (\JR::same($this->sensorAction, \org\allbinary\game\layer\SensorActionFactory::getInstance_0()->EVADE))) || (((!\JR::same($this->currentTargetLayerInterfaceP, \org\allbinary\game\layer\special\CollidableDestroyableDamageableLayer::getNullInstance_0())) && ($this->getCurrentTargetDistance_0() >= \JR::i32($this->longWeaponRange + $this->currentTargetLayerInterfaceP->getHalfHeight_0())))))) {
            $this->repeatedToLong->setStartTimeTNT_0();
            return true;
        }
        if ($this->repeatedToLong->isTimeTNT_0()) {
            $message = ('Repeating too long: ' . \JR::str($this->getMovementLogicAsString_0()));
            \org\allbinary\logic\communication\log\ForcedLogUtil::log_2($message, $this->associatedAdvancedRTSGameLayer);
        }
        return false;
    }
    public function getMovementLogicAsString_0() {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1('isTrackingWaypoint: ');
        $stringBuffer->appendboolean_1($this->isTrackingWaypoint_0());
        $stringBuffer->append_1(' sensorAction: ');
        $stringBuffer->append_1($this->sensorAction->name);
        $stringBuffer->append_1(' getCurrentTargetLayerInterface: ');
        $stringBuffer->append_1(\org\allbinary\logic\string\StringUtil::getInstance_0()->toString_1($this->currentTargetLayerInterfaceP));
        if ((!\JR::same($this->currentTargetLayerInterfaceP, \org\allbinary\game\layer\special\CollidableDestroyableDamageableLayer::getNullInstance_0()))) {
            $stringBuffer->append_1(' Target Range: ');
            $stringBuffer->appendint_1($this->getCurrentTargetDistance_0());
            $stringBuffer->append_1(' >= ');
            $stringBuffer->appendint_1(\JR::i32($this->longWeaponRange + $this->currentTargetLayerInterfaceP->getHalfHeight_0()));
        }
        return $stringBuffer->toString_0();
    }
    public function isMovingFromStopped_0() {
        return $this->movingFromStopped;
    }
    public function setMovingFromStopped_1($movingFromStopped) {
        $this->movingFromStopped = $movingFromStopped;
    }
    public function setWaypointPathsList_1($waypointPathsList) {
        $this->waypointPathsListP = $waypointPathsList;
    }
    public function getWaypointPathsList_0() {
        return $this->waypointPathsListP;
    }
    public function isMoving_0() {
        return $this->moving;
    }
    public function setMoving_1($moving) {
        $this->moving = $moving;
    }
    public function isTrackingWaypoint_0() {
        return $this->trackingWaypoint;
    }
    public function getPossibleTargetList_0() {
        return $this->possibleTargetList;
    }
    public function setLastPathGeographicMapCellPosition_1($lastPathGeographicMapCellPosition) {
        $this->lastPathGeographicMapCellPosition = $lastPathGeographicMapCellPosition;
    }
    public function getLastPathGeographicMapCellPosition_0() {
        return $this->lastPathGeographicMapCellPosition;
    }
    public function setCurrentPathGeographicMapCellPosition_1($currentPathGeographicMapCellPosition) {
        $this->currentPathGeographicMapCellPosition = $currentPathGeographicMapCellPosition;
    }
    public function getCurrentPathGeographicMapCellPosition_0() {
        return $this->currentPathGeographicMapCellPosition;
    }
    public function setSensorAction_1($sensorAction) {
        $this->sensorAction = $sensorAction;
    }
    public function getSensorAction_0() {
        return $this->sensorAction;
    }
    public function setCurrentTargetLayerInterface_1($currentTargetLayerInterface) {
        $this->currentTargetLayerInterfaceP = $currentTargetLayerInterface;
    }
    public function getCurrentTargetLayerInterface_0() {
        return $this->currentTargetLayerInterfaceP;
    }
    public function setCurrentTargetDistance_1($currentTargetDistance) {
        $this->currentTargetDistance = $currentTargetDistance;
    }
    public function getCurrentTargetDistance_0() {
        return $this->currentTargetDistance;
    }
    public function getCompleteTimeDelayHelper_0() {
        return $this->completeTimeDelayHelper;
    }
    public function getCurrentGeographicMapCellHistory_0() {
        return $this->currentGeographicMapCellHistoryP;
    }
    public function setTrackingWaypoint_1($trackingWaypoint) {
        $this->trackingWaypoint = $trackingWaypoint;
    }
}

\org\allbinary\game\layer\unit\UnitWaypointBehavior::jclinit();

