<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\unit;

class UnitWaypointBehavior2 extends \org\allbinary\game\layer\unit\UnitWaypointBehavior {
    public $logUtil = null;
    public $unitWaypointStrings = null;
    public $basicColorFactory = null;
    public $layerDistanceUtil = null;
    public $pathFindingThreadPool = null;
    public $progressTimeDelayHelper = null;
    public $wanderPathsList = null;
    public $waypointPathRunnable = null;
    public $sensorRange = 0;
    public $closeRange = 0;
    public $nextUnvisitedPathGeographicMapCellPosition = null;
    public $afterNextUnvisitedPathGeographicMapCellPosition = null;
    public $waitingOnTargetPath = false;
    public $waitingOnWaypointPath = false;
    public $targetWithoutCachedPathLayerInterface = null;
    public $buildingSteeringVisitor = null;
    public static $jci_UnitWaypointBehavior2 = false;
    public static $runningWaypointPathList = null;
    public static $TARGET_DISTANCE = 'Target Distance';
    public static $TARGET_LAYER = 'Target Layer';

    public static function jclinit() {
        if (self::$jci_UnitWaypointBehavior2) {
            return;
        }
        self::$jci_UnitWaypointBehavior2 = true;
        self::$runningWaypointPathList = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
    }

    public function initFields_UnitWaypointBehavior2() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->unitWaypointStrings = \org\allbinary\game\layer\unit\UnitWaypointStrings::getInstance_0();
        $this->basicColorFactory = \org\allbinary\graphics\color\BasicColorFactory::getInstance_0();
        $this->layerDistanceUtil = \org\allbinary\math\LayerDistanceUtil::getInstance_0();
        $this->pathFindingThreadPool = \org\allbinary\thread\PathFindingThreadPool::getInstance_0();
        $this->sensorRange = 0;
        $this->closeRange = 0;
        $this->nextUnvisitedPathGeographicMapCellPosition = \org\allbinary\media\graphics\geography\map\SimpleGeographicMapCellPositionFactory::$NULL_GEOGRAPHIC_MAP_CELL_POSITION;
        $this->afterNextUnvisitedPathGeographicMapCellPosition = \org\allbinary\media\graphics\geography\map\SimpleGeographicMapCellPositionFactory::$NULL_GEOGRAPHIC_MAP_CELL_POSITION;
        $this->targetWithoutCachedPathLayerInterface = \org\allbinary\game\layer\special\CollidableDestroyableDamageableLayer::getNullInstance_0();
        $this->buildingSteeringVisitor = (new \org\allbinary\game\layer\unit\UnitWaypointBehavior2_BuildingSteeringVisitor())->jinit_UnitWaypointBehavior2_BuildingSteeringVisitor_0($this);
        return $this;
    }
    public function jinit_UnitWaypointBehavior2_2($ownerAdvancedRTSGameLayer, $fakeWaypoint) {
        $this->jinit_UnitWaypointBehavior_2($ownerAdvancedRTSGameLayer, $fakeWaypoint);
        $this->initFields_UnitWaypointBehavior2();
        $this->progressTimeDelayHelper = (new \org\allbinary\time\TimeDelayHelper())->jinit_TimeDelayHelper_1(5000);
        $this->wanderPathsList = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $features = \org\allbinary\game\configuration\feature\Features::getInstance_0();
        $this->waypointPathRunnable = (\org\allbinary\J2MEUtil::isHTML_0() ? (new \org\allbinary\game\layer\MultipassWaypointPathRunnable())->jinit_MultipassWaypointPathRunnable_0() : (new \org\allbinary\game\layer\WaypointPathRunnable())->jinit_WaypointPathRunnable_0());
        return $this;
    }
    public function initRange_1($weaponRange) {
        parent::initRange_1($weaponRange);
        $this->closeRange = $weaponRange;
        $this->sensorRange = \JR::i32($weaponRange * 4);
        $this->associatedAdvancedRTSGameLayer->waypoint2LogHelperP->initRange_3($this->associatedAdvancedRTSGameLayer, $this->closeRange, $this->sensorRange);
    }
    public function getNextUnvisitedPathGeographicMapCellPosition_0() {
        return $this->nextUnvisitedPathGeographicMapCellPosition;
    }
    public function isRunning_0() {
        if ($this->waypointPathRunnable->isRunning_0()) {
            return true;
        } else {
            return false;
        }
    }
    public function processTick_1($allBinaryLayerManager) {
        if ($this->waypointPathRunnable->isRunning_0()) {
            if ((!\JR::same($this->waypointPathsListP, self::$runningWaypointPathList))) {
                $this->waypointPathRunnable->setRunning_1(false);
                if ($this->waitingOnTargetPath) {
                    $this->setTargetPath_0();
                } else if ($this->waitingOnWaypointPath) {
                    $this->setWaypointPath_1($this->waypointPathRunnable->getTargetLayer_0());
                } else {
                    throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Should not happen'));
                }
            } else {
                return;
            }
        }
        $this->processTargetList_0();
        if ((!$this->waypointPathRunnable->isRunning_0())) {
            $this->processWaypoint_0();
        } else {
            return;
        }
        if ((!$this->waypointPathRunnable->isRunning_0())) {
            $this->processTargeting_0();
        } else {
            return;
        }
        if ((!$this->waypointPathRunnable->isRunning_0())) {
            $this->teleportIfNoProgress_0();
        } else {
            return;
        }
    }
    public function onEnemyMovement_1($layerInterface) {
        $anotherTargetDistance = $this->layerDistanceUtil->getDistance_2($this->associatedAdvancedRTSGameLayer, $layerInterface);
        if ((\JR::same($layerInterface, $this->currentTargetLayerInterfaceP))) {
            $this->setCurrentTargetDistance_1($anotherTargetDistance);
        } else {
            $this->processPossibleTarget_2($layerInterface, $anotherTargetDistance);
        }
    }
    public function processPossibleTarget_2($layerInterface, $anotherTargetDistance) {
        $isShorterThanCurrentTargetDistance = ($this->getCurrentTargetDistance_0() > $anotherTargetDistance);
        $isCurrentTargetDestroyed = ((!\JR::same($this->currentTargetLayerInterfaceP, \org\allbinary\game\layer\special\CollidableDestroyableDamageableLayer::getNullInstance_0())) && $this->currentTargetLayerInterfaceP->isDestroyed_0());
        $this->associatedAdvancedRTSGameLayer->waypoint2LogHelperP->processPossibleTarget_6($this->associatedAdvancedRTSGameLayer, $this, $layerInterface, $anotherTargetDistance, $isShorterThanCurrentTargetDistance, $isCurrentTargetDestroyed);
        if ((($this->isWaypointListEmptyOrOnlyTargets_0() && $this->isInSensorRange_2($layerInterface, $anotherTargetDistance)) && (($isShorterThanCurrentTargetDistance || $isCurrentTargetDestroyed)))) {
            $this->associatedAdvancedRTSGameLayer->waypoint2LogHelperP->processSetTarget_4($this->associatedAdvancedRTSGameLayer, $this, $layerInterface, $anotherTargetDistance);
            $this->setTarget_2($layerInterface, $anotherTargetDistance);
        } else if (($this->isCloseRange_2($layerInterface, $anotherTargetDistance) && (($isShorterThanCurrentTargetDistance || $isCurrentTargetDestroyed)))) {
            $this->associatedAdvancedRTSGameLayer->waypoint2LogHelperP->processPossibleTargetCloser_4($this->associatedAdvancedRTSGameLayer, $this, $layerInterface, $anotherTargetDistance);
            $this->setTarget_2($layerInterface, $anotherTargetDistance);
        }
    }
    public function teleportIfNoProgress_0() {
        if (($this->isTrackingWaypoint_0() || $this->associatedAdvancedRTSGameLayer->getParentLayer_0()->isDestroyed_0())) {
            if (($this->progressTimeDelayHelper->isTimeTNT_0() && (!\JR::same($this->nextUnvisitedPathGeographicMapCellPosition, \org\allbinary\media\graphics\geography\map\SimpleGeographicMapCellPositionFactory::$NULL_GEOGRAPHIC_MAP_CELL_POSITION)))) {
                $this->associatedAdvancedRTSGameLayer->teleportTo_1($this->nextUnvisitedPathGeographicMapCellPosition);
            }
            if ($this->getCompleteTimeDelayHelper_0()->isTimeTNT_0()) {
                $geographicMapCellPosition = $this->currentGeographicMapCellHistoryP->getTracked_0()->get_1(\JR::i32($this->currentGeographicMapCellHistoryP->getSize_0() - 1));
                $this->associatedAdvancedRTSGameLayer->teleportTo_1($geographicMapCellPosition);
            }
        }
    }
    public function setTarget_2($layerInterface, $anotherTargetDistance) {
        $this->associatedAdvancedRTSGameLayer->waypoint2LogHelperP->setTarget_4($this->associatedAdvancedRTSGameLayer, $this, $layerInterface, $anotherTargetDistance);
        $this->associatedAdvancedRTSGameLayer->getCaptionAnimationHelper_0()->update_2($this->unitWaypointStrings->TARGET, \org\allbinary\graphics\color\BasicColorFactory::getInstance_0()->GREEN);
        $this->associatedAdvancedRTSGameLayer->setLoad_1(0);
        $this->setCurrentTargetDistance_1($anotherTargetDistance);
        $this->setCurrentTargetLayerInterface_1($layerInterface);
        $this->setTrackingWaypoint_1(false);
        $this->targetList->clear_0();
        if (((!$this->isCloseRange_2($layerInterface, $anotherTargetDistance)) && $this->canInsertWaypoint_2(0, $this->currentTargetLayerInterfaceP))) {
            $geographicMapCellPosition = $this->associatedAdvancedRTSGameLayer->getCurrentGeographicMapCellPosition_0();
            $pathFindingLayerInterface = ($this->currentTargetLayerInterfaceP);
            $waypoint = $pathFindingLayerInterface->getWaypointBehavior_0()->getWaypoint_0();
            $list = $waypoint->getPathsListFromCacheOnly_1($geographicMapCellPosition);
            $this->setWaypointPathsList_1($list);
            if (($this->waypointPathsListP === null)) {
                $this->targetWithoutCachedPathLayerInterface = $this->currentTargetLayerInterfaceP;
            } else if (($this->waypointPathsListP->size_0() != 0)) {
                $this->setTargetPath_0();
            }
        }
    }
    public function setTargetPath_0() {
        if ((!\JR::same($this->currentTargetLayerInterfaceP, \org\allbinary\game\layer\special\CollidableDestroyableDamageableLayer::getNullInstance_0()))) {
            if ($this->currentTargetLayerInterfaceP->isDestroyed_0()) {
                $this->associatedAdvancedRTSGameLayer->waypoint2LogHelperP->setTargetPath_1($this->associatedAdvancedRTSGameLayer);
                $this->associatedAdvancedRTSGameLayer->getCaptionAnimationHelper_0()->update_2($this->unitWaypointStrings->KILL, $this->basicColorFactory->ORANGE);
                $this->clearTarget_0();
                return;
            }
            if ((\JR::same($this->currentTargetLayerInterfaceP, $this->waypointPathRunnable->getTargetLayer_0()))) {
                $this->associatedAdvancedRTSGameLayer->waypoint2LogHelperP->setTargetPathIgnoreNewPath_2($this->associatedAdvancedRTSGameLayer, $this);
                $this->insertWaypoint_2(0, $this->currentTargetLayerInterfaceP);
                $this->setRandomGeographicMapCellHistory_1($this->waypointPathsListP);
            }
        }
    }
    public function setGeographicMapCellHistoryPath_1($geographicMapCellPositionBasicArrayList) {
        $this->setCurrentPathGeographicMapCellPosition_1(\org\allbinary\media\graphics\geography\map\SimpleGeographicMapCellPositionFactory::$NULL_GEOGRAPHIC_MAP_CELL_POSITION);
        $this->nextUnvisitedPathGeographicMapCellPosition = \org\allbinary\media\graphics\geography\map\SimpleGeographicMapCellPositionFactory::$NULL_GEOGRAPHIC_MAP_CELL_POSITION;
        parent::setGeographicMapCellHistoryPath_1($geographicMapCellPositionBasicArrayList);
    }
    public function processWaypoint_0() {
        $size = $this->targetList->size_0();
        if (($size > 0)) {
            $targetLayer = $this->targetList->get_1(0);
            $this->associatedAdvancedRTSGameLayer->waypoint2LogHelperP->processWaypoint_4($this->associatedAdvancedRTSGameLayer, $this, $targetLayer, $size);
            if ($targetLayer->isDestroyed_0()) {
                $this->associatedAdvancedRTSGameLayer->getCaptionAnimationHelper_0()->update_2($this->unitWaypointStrings->WAYPOINT_DESTROYED_SHORT, $this->basicColorFactory->YELLOW);
                $this->removeWaypoint_2($targetLayer, $this->unitWaypointStrings->WAYPOINT_DESTROYED);
            } else {
                $geographicMapCellPosition = $this->associatedAdvancedRTSGameLayer->getCurrentGeographicMapCellPosition_0();
                if ($this->isTrackingWaypoint_0()) {
                    $this->associatedAdvancedRTSGameLayer->waypoint2LogHelperP->processWaypointTracked_2($this->associatedAdvancedRTSGameLayer, $this);
                    if ($this->visitIfAtMidPoint_1($geographicMapCellPosition)) {
                        $this->associatedAdvancedRTSGameLayer->waypoint2LogHelperP->processWaypointTrackedVisit_2($this->associatedAdvancedRTSGameLayer, $geographicMapCellPosition);
                    }
                    if (($this->currentGeographicMapCellHistoryP->isAllVisited2_0() && (!\JR::same($this->currentTargetLayerInterfaceP, \org\allbinary\game\layer\special\CollidableDestroyableDamageableLayer::getNullInstance_0())))) {
                        $oldWaypointLayer = $this->currentTargetLayerInterfaceP;
                        $oldWaypointLayer->getWaypointBehavior_0()->getWaypoint_0()->visit_1($this->associatedAdvancedRTSGameLayer);
                        $this->associatedAdvancedRTSGameLayer->getCaptionAnimationHelper_0()->update_2($this->unitWaypointStrings->ALL_VISITED_SHORT, $this->basicColorFactory->GREEN);
                        $this->removeWaypoint_2($this->currentTargetLayerInterfaceP, $this->unitWaypointStrings->ALL_VISITED);
                    }
                } else if ((($this->currentTargetLayerInterfaceP === null) || $this->waypointOverridesAttacking)) {
                    $list = $targetLayer->getWaypointBehavior_0()->getWaypoint_0()->getPathsListFromCacheOnly_1($geographicMapCellPosition);
                    $this->setWaypointPathsList_1($list);
                    if (($this->waypointPathsListP === null)) {
                        $this->waitingOnWaypointPath = true;
                        $this->associatedAdvancedRTSGameLayer->getCaptionAnimationHelper_0()->update_2($this->unitWaypointStrings->THINKING, $this->basicColorFactory->GREEN);
                        $this->runWaypointPathTask_1($targetLayer);
                        return;
                    }
                    $this->setWaypointPath_1($targetLayer);
                }
            }
        }
    }
    public function wander_0() {
        if ($this->currentGeographicMapCellHistoryP->isAllVisited2_0()) {
            $this->associatedAdvancedRTSGameLayer->waypoint2LogHelperP->wander_1($this->associatedAdvancedRTSGameLayer);
            $this->associatedAdvancedRTSGameLayer->getCaptionAnimationHelper_0()->update_2($this->unitWaypointStrings->WANDERING, $this->basicColorFactory->RED);
            $this->wanderPathsList->clear_0();
            $this->wanderPathsList->add_1($this->associatedAdvancedRTSGameLayer->getSurroundingGeographicMapCellPositionList_0());
            $this->setRandomGeographicMapCellHistory_1($this->wanderPathsList);
        }
        $this->visitIfAtMidPoint_1($this->getCurrentPathGeographicMapCellPosition_0());
        $this->updateCurrentPathGeographicMapCellPosition_0();
        $this->associatedAdvancedRTSGameLayer->trackTo_1($this->unitWaypointStrings->NEXT_PATH_NODE);
    }
    public function visitIfAtMidPoint_1($geographicMapCellPosition) {
        $unitLayer = $this->associatedAdvancedRTSGameLayer;
        if (((!\JR::same($geographicMapCellPosition, \org\allbinary\media\graphics\geography\map\SimpleGeographicMapCellPositionFactory::$NULL_GEOGRAPHIC_MAP_CELL_POSITION)) && ($this->nextUnvisitedPathGeographicMapCellPosition === $geographicMapCellPosition))) {
            $point = $geographicMapCellPosition->getMidPoint_0();
            $afterNextPoint = $this->afterNextUnvisitedPathGeographicMapCellPosition->getMidPoint_0();
            $beyondMidPoint = true;
            if (($geographicMapCellPosition->getColumn_0() == $this->afterNextUnvisitedPathGeographicMapCellPosition->getColumn_0())) {
            } else if (($point->getX_0() < $afterNextPoint->getX_0())) {
                if ((\JR::i32($unitLayer->getXP_0() + $unitLayer->getHalfWidth_0()) < $point->getX_0())) {
                    $beyondMidPoint = false;
                }
            } else {
                if ((\JR::i32($unitLayer->getXP_0() + $unitLayer->getHalfWidth_0()) > $point->getX_0())) {
                    $beyondMidPoint = false;
                }
            }
            if (($geographicMapCellPosition->getRow_0() == $this->afterNextUnvisitedPathGeographicMapCellPosition->getRow_0())) {
            } else if (($point->getY_0() < $afterNextPoint->getY_0())) {
                if ((\JR::i32($unitLayer->getYP_0() + $unitLayer->getHalfHeight_0()) < $point->getY_0())) {
                    $beyondMidPoint = false;
                }
            } else {
                if ((\JR::i32($unitLayer->getYP_0() + $unitLayer->getHalfHeight_0()) > $point->getY_0())) {
                    $beyondMidPoint = false;
                }
            }
            if ($beyondMidPoint) {
                return $this->currentGeographicMapCellHistoryP->visit_1($geographicMapCellPosition);
            }
        }
        return false;
    }
    public function processTargetList_0() {
        $this->targetWithoutCachedPathLayerInterface = \org\allbinary\game\layer\special\CollidableDestroyableDamageableLayer::getNullInstance_0();
        $index = \JR::i32($this->getPossibleTargetList_0()->size_0() - 1);
        for (; ($index >= 0); $index = \JR::i32($index - 1)) {
            $layerInterface = $this->getPossibleTargetList_0()->get_1($index);
            if ($layerInterface->isDestroyed_0()) {
                $this->getPossibleTargetList_0()->remove_1($layerInterface);
            } else {
                $this->onEnemyMovement_1($layerInterface);
            }
        }
        if ((!\JR::same($this->targetWithoutCachedPathLayerInterface, \org\allbinary\game\layer\special\CollidableDestroyableDamageableLayer::getNullInstance_0()))) {
            $this->waitingOnTargetPath = true;
            $this->associatedAdvancedRTSGameLayer->getCaptionAnimationHelper_0()->update_2($this->unitWaypointStrings->THINKING_ABOUT_TARGET, $this->basicColorFactory->GREEN);
            $this->runWaypointPathTask_1($this->currentTargetLayerInterfaceP);
        }
        $this->getPossibleTargetList_0()->clear_0();
    }
    public function processTargeting_0() {
        if (((!\JR::same($this->currentTargetLayerInterfaceP, \org\allbinary\game\layer\special\CollidableDestroyableDamageableLayer::getNullInstance_0())) && (($this->isInSensorRange_2($this->currentTargetLayerInterfaceP, $this->getCurrentTargetDistance_0()) || $this->isTrackingWaypoint_0())))) {
            if ($this->currentTargetLayerInterfaceP->isDestroyed_0()) {
                $this->associatedAdvancedRTSGameLayer->waypoint2LogHelperP->targetDestroyed_1($this->associatedAdvancedRTSGameLayer);
                $this->associatedAdvancedRTSGameLayer->getCaptionAnimationHelper_0()->update_2($this->unitWaypointStrings->KILL, $this->basicColorFactory->ORANGE);
                $this->clearTarget_0();
                return;
            }
            $dx = 0;
            $dy = 0;
            if ($this->isTrackingWaypoint_0()) {
                $this->updateCurrentPathGeographicMapCellPosition_0();
                $point = $this->nextUnvisitedPathGeographicMapCellPosition->getMidPoint_0();
                $dx = \JR::i32(\JR::i32($this->associatedAdvancedRTSGameLayer->getXP_0() + $this->associatedAdvancedRTSGameLayer->getHalfWidth_0()) - $point->getX_0());
                $dy = \JR::i32(\JR::i32($this->associatedAdvancedRTSGameLayer->getYP_0() + $this->associatedAdvancedRTSGameLayer->getHalfHeight_0()) - $point->getY_0());
                $this->associatedAdvancedRTSGameLayer->waypoint2LogHelperP->processTargeting_3($this->associatedAdvancedRTSGameLayer, $dx, $dy);
            } else {
                $this->associatedAdvancedRTSGameLayer->waypoint2LogHelperP->processTargetingNonWayPoint_3($this->associatedAdvancedRTSGameLayer, $dx, $dy);
                $dx = \JR::i32((\JR::i32($this->associatedAdvancedRTSGameLayer->getXP_0() + $this->associatedAdvancedRTSGameLayer->getHalfWidth_0())) - (\JR::i32($this->currentTargetLayerInterfaceP->getXP_0() + $this->currentTargetLayerInterfaceP->getHalfWidth_0())));
                $dy = \JR::i32((\JR::i32($this->associatedAdvancedRTSGameLayer->getYP_0() + $this->associatedAdvancedRTSGameLayer->getHalfHeight_0())) - (\JR::i32($this->currentTargetLayerInterfaceP->getYP_0() + $this->currentTargetLayerInterfaceP->getHalfHeight_0())));
            }
            $this->associatedAdvancedRTSGameLayer->trackToDXY_2($dx, $dy);
        } else {
            if ($this->associatedAdvancedRTSGameLayer->getParentLayer_0()->isDestroyed_0()) {
                $this->wander_0();
            } else {
                if ($this->associatedAdvancedRTSGameLayer->showMoreCaptionStates) {
                    $this->associatedAdvancedRTSGameLayer->getCaptionAnimationHelper_0()->update_2($this->unitWaypointStrings->STOP, $this->basicColorFactory->YELLOW);
                }
                $this->associatedAdvancedRTSGameLayer->allStop_0();
            }
        }
    }
    public function updateCurrentPathGeographicMapCellPosition_0() {
        $this->setLastPathGeographicMapCellPosition_1($this->getCurrentPathGeographicMapCellPosition_0());
        $this->setCurrentPathGeographicMapCellPosition_1($this->nextUnvisitedPathGeographicMapCellPosition);
        $this->nextUnvisitedPathGeographicMapCellPosition = $this->currentGeographicMapCellHistoryP->getFirstUnvisited_0();
        $this->afterNextUnvisitedPathGeographicMapCellPosition = $this->currentGeographicMapCellHistoryP->getAfterIfNotLast_1($this->nextUnvisitedPathGeographicMapCellPosition);
        if ((!\JR::same($this->getCurrentPathGeographicMapCellPosition_0(), $this->nextUnvisitedPathGeographicMapCellPosition))) {
            $this->progressTimeDelayHelper->setStartTimeTNT_0();
        }
    }
    public function setWaypointPath_1($waypointLayer) {
        if (($this->waypointPathsListP->size_0() != 0)) {
            $this->setCurrentTargetLayerInterface_1($waypointLayer);
            $MAX = \java\lang\Integer::$MAX_VALUE;
            $this->setCurrentTargetDistance_1($MAX);
            $this->setRandomGeographicMapCellHistory_1($this->waypointPathsListP);
        } else {
            $waypointLayer->getWaypointBehavior_0()->getWaypoint_0()->visit_1($this->associatedAdvancedRTSGameLayer);
            $this->associatedAdvancedRTSGameLayer->getCaptionAnimationHelper_0()->update_2($this->unitWaypointStrings->ALREADY_THERE_SHORT, $this->basicColorFactory->YELLOW);
            $this->removeWaypoint_2($waypointLayer, $this->unitWaypointStrings->ALREADY_THERE);
        }
    }
    public function runWaypointPathTask_1($waypointLayer) {
        $this->setWaypointPathsList_1(self::$runningWaypointPathList);
        if ($this->waypointPathRunnable->isRunning_0()) {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Should never be running here'));
        }
        $this->waypointPathRunnable->setRunning_1(true);
        $this->waypointPathRunnable->setUnitLayer_1($this->associatedAdvancedRTSGameLayer);
        $this->waypointPathRunnable->setTargetLayer_1($waypointLayer);
        $this->pathFindingThreadPool->runTask_1($this->waypointPathRunnable);
    }
    public function removeWaypoint_2($waypointLayer, $reason) {
        $this->associatedAdvancedRTSGameLayer->waypoint2LogHelperP->removeWaypoint_4($this->associatedAdvancedRTSGameLayer, $this, $waypointLayer, $reason);
        $this->targetList->remove_1($waypointLayer);
        $this->associatedAdvancedRTSGameLayer->waypoint2LogHelperP->removeWaypointList_3($this->associatedAdvancedRTSGameLayer, $this, $this->targetList);
        if ((\JR::same($this->currentTargetLayerInterfaceP, $waypointLayer))) {
            $this->associatedAdvancedRTSGameLayer->waypoint2LogHelperP->removeWaypointClear_1($this->associatedAdvancedRTSGameLayer);
            $this->clearTarget_0();
        }
    }
    public function clearTarget_0() {
        $this->associatedAdvancedRTSGameLayer->waypoint2LogHelperP->clearTarget_1($this->associatedAdvancedRTSGameLayer);
        $this->setCurrentTargetLayerInterface_1(\org\allbinary\game\layer\special\CollidableDestroyableDamageableLayer::getNullInstance_0());
        $this->setTrackingWaypoint_1(false);
        $MAX = \java\lang\Integer::$MAX_VALUE;
        $this->setCurrentTargetDistance_1($MAX);
        \org\allbinary\game\tracking\TrackingEventHandler::getInstance_0()->fireEvent_1($this->associatedAdvancedRTSGameLayer->getTrackingEvent_0());
    }
    public function isWaypointListEmptyOrOnlyTargets_0() {
        $list = $this->targetList;
        if (($list->size_0() == 0)) {
            return true;
        }
        $index = \JR::i32($list->size_0() - 1);
        for (; ($index >= 0); $index = \JR::i32($index - 1)) {
            $layerInterface = $list->get_1($index);
            if ($layerInterface->isWaypointListEmptyOrOnlyTargets_0()) {
                return false;
            }
        }
        return true;
    }
    public function isCloseRange_2($layerInterface, $targetDistance) {
        return ($targetDistance < \JR::i32($this->closeRange + $layerInterface->getHalfHeight_0()));
    }
    public function isInSensorRange_2($layerInterface, $targetDistance) {
        return ($targetDistance < \JR::i32($this->sensorRange + $layerInterface->getHalfHeight_0()));
    }
    public function getCurrentTargetingStateString_0() {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        if ((!\JR::same($this->currentTargetLayerInterfaceP, \org\allbinary\game\layer\special\CollidableDestroyableDamageableLayer::getNullInstance_0()))) {
            $stringBuffer->append_1(self::$TARGET_LAYER);
            $stringBuffer->append_1($this->commonSeps->SPACE);
            $stringBuffer->append_1($this->currentTargetLayerInterfaceP->getName_0());
            $stringBuffer->append_1(' with ');
            $stringBuffer->append_1(self::$TARGET_DISTANCE);
            $stringBuffer->append_1($this->commonSeps->SPACE);
            $stringBuffer->appendint_1($this->getCurrentTargetDistance_0());
        }
        return $stringBuffer->toString_0();
    }
    public function addWaypointFromUser_1($advancedRTSGameLayer) {
        if ($advancedRTSGameLayer->isDestroyed_0()) {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1(('Trying to add a dead: ' . \JR::str($advancedRTSGameLayer))));
        }
        $this->associatedAdvancedRTSGameLayer->waypoint2LogHelperP->addWaypointFromUser_2($this->associatedAdvancedRTSGameLayer, $advancedRTSGameLayer);
        $this->targetList->clear_0();
        $this->targetList->add_1($advancedRTSGameLayer);
        $this->clearTarget_0();
    }
    public function addBuildingChase_2($allbinaryLayer, $cellPosition) {
        if ((!\JV::contains_1($this->buildingSteeringVisitor->getList_0(), $allbinaryLayer))) {
            $this->buildingSteeringVisitor->getList_0()->add_1($allbinaryLayer);
            $this->buildingSteeringVisitor->getPositionList_0()->add_1($cellPosition);
        }
        if ((!\JV::contains_1($this->getSteeringVisitorList_0(), $this->buildingSteeringVisitor))) {
            $this->getSteeringVisitorList_0()->add_1($this->buildingSteeringVisitor);
        }
    }
    public function buildingChase_2($allbinaryLayer, $cellPosition) {
        return $this->associatedAdvancedRTSGameLayer->buildingChase_2($allbinaryLayer, $cellPosition);
    }
}

class UnitWaypointBehavior2_BuildingSteeringVisitor extends \org\allbinary\game\layer\SteeringVisitor {
    public $jouter = null;
    public $positionList = null;
    public static $jci_UnitWaypointBehavior2_BuildingSteeringVisitor = false;

    public static function jclinit() {
        if (self::$jci_UnitWaypointBehavior2_BuildingSteeringVisitor) {
            return;
        }
        self::$jci_UnitWaypointBehavior2_BuildingSteeringVisitor = true;
    }

    public function initFields_UnitWaypointBehavior2_BuildingSteeringVisitor() {
            $this->positionList = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $this;
    }

    public function jinit_UnitWaypointBehavior2_BuildingSteeringVisitor_0($jouter) {
        $this->jouter = $jouter;
        $this->jinit_SteeringVisitor_0();
        $this->initFields_UnitWaypointBehavior2_BuildingSteeringVisitor();
        return $this;
    }
        public function visit_1($anyType) {
            $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
            try {
                if (($this->getList_0()->size_0() > 0)) {
                    $allbinaryLayer = $this->getList_0()->get_1(0);
                    $cellPosition = $this->getPositionList_0()->get_1(0);
                    $clear = $this->jouter->buildingChase_2($allbinaryLayer, $cellPosition);
                    if ($clear) {
                        $this->getList_0()->clear_0();
                        $this->positionList->clear_0();
                        return \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT;
                    }
                    return \org\allbinary\logic\java\bool\BooleanFactory::getInstance_0()->FALSE;
                }
                return \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT;
            } catch (\Throwable $jxN93559) {
                $jcN93559 = \JR::caught($jxN93559);
                if (($jcN93559 instanceof \java\lang\Exception)) {
                    $e = $jcN93559;
                $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
                $logUtil->put_4($commonStrings->EXCEPTION, $this, 'visit', $e);
                return \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT;
                } else {
                    throw $jxN93559;
                }
            }
        }
        public function getPositionList_0() {
            return $this->positionList;
        }
}

\org\allbinary\game\layer\unit\UnitWaypointBehavior2::jclinit();
\org\allbinary\game\layer\unit\UnitWaypointBehavior2_BuildingSteeringVisitor::jclinit();

