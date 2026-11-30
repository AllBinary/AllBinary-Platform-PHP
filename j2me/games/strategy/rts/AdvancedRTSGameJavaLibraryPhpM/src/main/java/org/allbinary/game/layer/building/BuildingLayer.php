<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\building;

class BuildingLayer extends \org\allbinary\game\layer\AdvancedRTSGameLayer implements \org\allbinary\animation\RotationAnimationInterfaceCompositeInterface, \org\allbinary\game\tracking\TrackingEventListenerInterface {
    public $buildingLevelCost = 0;
    public $productivity = 0;
    public $efficiency = 0;
    public $efficiencyPerLevel = 0;
    public $trackingEvent = null;
    public $damageFloaters = null;
    public $damageFloatersPaintableInterface = null;
    public $healthBar = null;
    public $pathsHashtable = null;
    public $local = false;
    public $timeDelayHelper = null;
    public static $jci_BuildingLayer = false;

    public static function jclinit() {
        if (self::$jci_BuildingLayer) {
            return;
        }
        self::$jci_BuildingLayer = true;
    }

    public function initFields_BuildingLayer() {
        $this->timeDelayHelper = (new \org\allbinary\time\TimeDelayHelper())->jinit_TimeDelayHelper_1(3000);
        return $this;
    }
    public static function createSimulated_0() {
        $nullAnimationInterfaceFactoryInterface = \org\allbinary\animation\NullAnimationFactory::getFactoryInstance_0();
        $nullIndexedAnimationInterfaceFactoryInterface = \org\allbinary\animation\NullIndexedAnimationFactory::getFactoryInstance_0();
        return (new \org\allbinary\game\layer\building\BuildingLayer())->jinit_BuildingLayer_17(\org\allbinary\game\multiplayer\layer\RemoteInfo::$REMOTE_INFO, \org\allbinary\game\layer\building\SimulatedBuildingPropertiesFactory::getInstance_0(), \org\allbinary\game\layer\AdvancedRTSProperties::createPropertiesSimulated_0(), \org\allbinary\game\identification\GroupFactory::getInstance_0()->NULL_GROUP_ARRAY, \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, \org\allbinary\game\health\Health::$NULL_HEALTH, \org\allbinary\game\input\form\NullRTSFormInputFactory::getInstance_0(), $nullAnimationInterfaceFactoryInterface, $nullIndexedAnimationInterfaceFactoryInterface, $nullAnimationInterfaceFactoryInterface, $nullAnimationInterfaceFactoryInterface, $nullIndexedAnimationInterfaceFactoryInterface, \org\allbinary\animation\NullIndexedAnimationFactory::getFactoryInstance_0(), \org\allbinary\graphics\RectangleFactory::$SINGLETON, 0, 0);
    }
    public function jinit_BuildingLayer_17($remoteInfo, $buildingPropertiesFactory, $advancedRTSProperties, $groupInterface, $rootName, $name, $healthInterface, $rtsFormInput, $animationInterfaceFactoryInterface, $emptyAnimationInterfaceFactoryInterface, $baseAnimationInterfaceFactoryInterface, $buildAnimationInterfaceFactoryInterface, $verticleBuildAnimationInterfaceFactoryInterface, $proceduralAnimationInterfaceFactoryInterface, $rectangle, $x, $y) {
        $this->jinit_AdvancedRTSGameLayer_18($remoteInfo, \org\allbinary\game\layer\NullPathFindingLayer::$NULL_PATH_FINDING_LAYER, $advancedRTSProperties, $groupInterface, $rootName, $name, $healthInterface, $rtsFormInput, $animationInterfaceFactoryInterface, $emptyAnimationInterfaceFactoryInterface, $baseAnimationInterfaceFactoryInterface, $buildAnimationInterfaceFactoryInterface, $verticleBuildAnimationInterfaceFactoryInterface, $proceduralAnimationInterfaceFactoryInterface, $rectangle, $x, $y, (new \org\allbinary\game\view\TileLayerPositionIntoViewPosition())->jinit_TileLayerPositionIntoViewPosition_0());
        $this->initFields_BuildingLayer();
        $this->setCollidableInferface_1((new \org\allbinary\game\layer\CollidableRTSBehavior())->jinit_CollidableRTSBehavior_1(true));
        $this->getWaypointBehavior_0()->setWaypoint_1((new \org\allbinary\game\layer\waypoint\Waypoint())->jinit_Waypoint_2($this, \org\allbinary\media\audio\SelectSound::getInstance_0()));
        $this->damageFloaters = $buildingPropertiesFactory->getDamageFloaters_1($this);
        $this->damageFloatersPaintableInterface = $buildingPropertiesFactory->damageFloatersPaintableInterface;
        $this->healthBar = $buildingPropertiesFactory->getHealthBar_1($this);
        $this->pathsHashtable = $buildingPropertiesFactory->getHashtable_0();
        $this->setMaxLevel_1(30);
        $this->setProductivity_1(1);
        $this->setEfficiency_1($this->calculateEfficiency_0());
        $this->efficiencyPerLevel = $buildingPropertiesFactory->getEfficiencyPerLevel_1($this);
        $this->efficiency = $this->efficiencyPerLevel;
        $this->generateMoveOutOfBuildAreaPaths_0();
        $this->trackingEvent = $buildingPropertiesFactory->getTrackingEvent_1($this);
        return $this;
    }
    public function initVisibility_1($rtsPlayerLayerInterface) {
        $advancedRTSPlayerLayerInterface = $rtsPlayerLayerInterface;
        if ($advancedRTSPlayerLayerInterface->isLocalPlayer_0()) {
            $this->local = true;
            $this->addVisibility_0();
        } else {
            $this->local = false;
        }
        parent::initVisibility_1($rtsPlayerLayerInterface);
    }
    public function construct_1($rtsPlayerLayerInterface) {
        parent::construct_1($rtsPlayerLayerInterface);
        \org\allbinary\game\tracking\TrackingEventHandler::getInstance_0()->addListenerInterface_1($this);
    }
    public function onMovement_1($trackingEvent) {
        try {
            $layerInterface = $trackingEvent->getLayerInterface_0();
            if ((!\JR::same($layerInterface->getGroupInterface_0()[0], $this->getGroupInterface_0()[0]))) {
                $layerInterface->onMovementFound_1($this->trackingEvent);
            }
        } catch (\Throwable $jxN87514) {
            $jcN87514 = \JR::caught($jxN87514);
            if (($jcN87514 instanceof \java\lang\Exception)) {
                $e = $jcN87514;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'onMovement', $e);
            } else {
                throw $jxN87514;
            }
        }
    }
    public function processBuiltTick_1($allBinaryLayerManager) {
        if ($this->getHealthInterface_0()->isDamaged_0()) {
            $this->setAnimationInterface_1($this->destroyAnimationInterface);
        }
        if ((!$this->getHealthInterface_0()->isAlive_0())) {
            if ($this->isReadyForExplosion_0()) {
                $currentFrame = $this->destroyAnimationInterface->getFrame_0();
                $size = \JR::i32($this->destroyAnimationInterface->getSize_0() - 1);
                if ((($currentFrame == $size) && (!$this->timeDelayHelper->isTimeTNT_0()))) {
                    if ((!$this->getHealthInterface_0()->isAlive_0())) {
                        $this->setDestroyed_1(true);
                    }
                } else {
                    $this->destroyAnimationInterface->nextFrame_0();
                }
            } else {
                $this->setAnimationInterface_1($this->destroyAnimationInterface);
                \org\allbinary\media\audio\SecondaryPlayerQueueFactory::getInstance_0()->add_1(\org\allbinary\ag\weapon\media\audio\ExplosionBasicSound::getInstance_0());
                $this->shakeListener->onSmallShakeEvent_0();
                $this->vibration->vibrate_3($this->duration, 0, 0);
                $this->timeDelayHelper->setStartTimeTNT_0();
                $this->setReadyForExplosion_1(true);
            }
        } else {
            parent::processBuiltTick_1($allBinaryLayerManager);
        }
        $this->indexedButShouldBeRotationAnimationInterface->nextFrame_0();
    }
    public function calculateEfficiency_0() {
        return $this->efficiencyPerLevel;
    }
    public function getCost_0() {
        $total = \org\allbinary\game\layer\RTSLayerUtil::getInstance_0()->getCostExponential_1((\JR::i32($this->getLevel_0() * $this->getBuildingLevelCost_0())));
        return \JR::i32($total);
    }
    public function getDowngradeCost_0() {
        $downgradeCost = \org\allbinary\game\layer\RTSLayerUtil::getInstance_0()->getCostExponential_1((\JR::i32((\JR::i32($this->getLevel_0() - 1)) * $this->getBuildingLevelCost_0())));
        $this->logUtil->putF_3(('Cost: ' . ($downgradeCost)), $this, 'getDowngradeCost');
        return \JR::idiv(\JR::i32(\JR::i32($downgradeCost) * 9), 10);
    }
    public function getUpgradeCost_0() {
        $upgradeCost = \org\allbinary\game\layer\RTSLayerUtil::getInstance_0()->getCostExponential_1((\JR::i32((\JR::i32($this->getLevel_0() + 1)) * $this->getBuildingLevelCost_0())));
        return \JR::i32($upgradeCost);
    }
    public function downgrade_0() {
        parent::downgrade_0();
        $this->setProductivity_1(\JR::i32($this->getProductivity_0() - 1));
        $this->setEfficiency_1(\JR::i32($this->getEfficiency_0() - $this->calculateEfficiency_0()));
        $this->getHealthInterface_0()->setMaxHealth_1(\JR::i32($this->getHealthInterface_0()->getMaxHealth_0() - (\JR::i32((\JR::i32($this->getLevel_0() + 1)) * 100))));
    }
    public function upgrade_0() {
        parent::upgrade_0();
        $this->setProductivity_1(\JR::i32($this->getProductivity_0() + 1));
        $this->setEfficiency_1(\JR::i32($this->getEfficiency_0() + $this->calculateEfficiency_0()));
        $this->getHealthInterface_0()->setMaxHealth_1(\JR::i32($this->getHealthInterface_0()->getMaxHealth_0() + (\JR::i32($this->getLevel_0() * 100))));
    }
    public function getBuildingLevelCost_0() {
        return $this->buildingLevelCost;
    }
    public function setBuildingLevelCost_1($buildingLevelCost) {
        $this->buildingLevelCost = $buildingLevelCost;
    }
    public function getProductivity_0() {
        return $this->productivity;
    }
    public function setProductivity_1($productivity) {
        $this->productivity = $productivity;
    }
    public function getEfficiency_0() {
        return $this->efficiency;
    }
    public function setEfficiency_1($efficiency) {
        $this->efficiency = $efficiency;
    }
    public function generateMoveOutOfBuildAreaPaths_0() {
        $occupyList = $this->geographicMapCellPositionAreaBase->getOccupyingGeographicMapCellPositionList_0();
        $surroundList = $this->geographicMapCellPositionAreaBase->getSurroundingGeographicMapCellPositionList_0();
        $NO_DIRECTION = \org\allbinary\direction\DirectionFactory::getInstance_0()->NO_DIRECTION;
        $geographicMapDirectionUtil = \org\allbinary\media\graphics\geography\map\GeographicMapDirectionUtil::getInstance_0();
        $pathsList = null;
        $occupyGeographicMapCellPosition = null;
        $surroundGeographicMapCellPosition = null;
        $list = null;
        $index2 = \JR::i32($occupyList->size_0() - 1);
        for (; ($index2 >= 0); $index2 = \JR::i32($index2 - 1)) {
            $pathsList = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
            $occupyGeographicMapCellPosition = $occupyList->get_1($index2);
            $index = \JR::i32($surroundList->size_0() - 1);
            for (; ($index >= 0); $index = \JR::i32($index - 1)) {
                $surroundGeographicMapCellPosition = $surroundList->get_1($index);
                if ((!\JR::same($geographicMapDirectionUtil->getEightDirectionFromCellPositionToAdjacentCellPosition_2($surroundGeographicMapCellPosition, $occupyGeographicMapCellPosition), $NO_DIRECTION))) {
                    $list = (new \org\allbinary\util\BasicArrayListS())->jinit_BasicArrayListS_1(1);
                    $list->add_1($surroundGeographicMapCellPosition);
                    $pathsList->add_1($list);
                }
            }
            $this->pathsHashtable->put_2($occupyGeographicMapCellPosition, $pathsList);
        }
    }
    public function getMoveOutOfBuildAreaPath_1($geographicMapCellPosition) {
        $pathsList = $this->pathsHashtable->get_1($geographicMapCellPosition);
        return $pathsList;
    }
    public function getEndGeographicMapCellPositionList_0() {
        return $this->geographicMapCellPositionAreaBase->getSurroundingGeographicMapCellPositionList_0();
    }
    public function shouldHandleStartSameAsEnd_0() {
        return false;
    }
    public function paint_1($graphics) {
        if ($this->isVisible_0()) {
            parent::paint_1($graphics);
            $this->damageFloatersPaintableInterface->paint_1($graphics);
            $this->healthBar->paint_1($graphics);
        }
    }
    public function damage_2($damage, $damageType) {
        parent::damage_2($damage, $damageType);
        $this->damageFloaters->add_1($damage);
        if (($damage > 0)) {
            $this->getHealthInterface_0()->damage_1($damage);
        }
    }
    public function getDamage_1($damageType) {
        return 0;
    }
    public function addVisibility_0() {
        $geographicMapCellPositionArea = $this->geographicMapCellPositionAreaBase;
        $occupyList = $geographicMapCellPositionArea->getOccupyingGeographicMapCellPositionList_0();
        \org\allbinary\game\input\form\VisibleCellPositionsSingleton::getInstance_0()->addStationaryCellPositions_1($occupyList);
        $surroundList = $geographicMapCellPositionArea->getSurroundingGeographicMapCellPositionList_0();
        \org\allbinary\game\input\form\VisibleCellPositionsSingleton::getInstance_0()->addStationaryCellPositions_1($surroundList);
    }
    public function removeVisibility_0() {
        $occupyList = $this->geographicMapCellPositionAreaBase->getOccupyingGeographicMapCellPositionList_0();
        \org\allbinary\game\input\form\VisibleCellPositionsSingleton::getInstance_0()->removeStationaryCellPositions_1($occupyList);
        $surroundList = $this->geographicMapCellPositionAreaBase->getSurroundingGeographicMapCellPositionList_0();
        \org\allbinary\game\input\form\VisibleCellPositionsSingleton::getInstance_0()->removeStationaryCellPositions_1($surroundList);
    }
    public function setDestroyed_1($destroyed) {
        parent::setDestroyed_1($destroyed);
        if ($this->isDestroyed_0()) {
            \org\allbinary\media\graphics\geography\map\drop\DropCellPositionHistory::getInstance_0()->removeAll_1($this);
            \org\allbinary\game\tracking\TrackingEventHandler::getInstance_0()->removeListener_1($this);
            if ($this->local) {
                $this->removeVisibility_0();
            }
            if ((!$this->getHealthInterface_0()->isAlive_0())) {
                $damage = $this->getHealthInterface_0()->getMaxHealth_0();
                if (($damage > 10)) {
                    \org\allbinary\media\audio\SecondaryPlayerQueueFactory::getInstance_0()->add_1(\org\allbinary\ag\weapon\media\audio\ExplosionBasicSound::getInstance_0());
                    if (($damage < 100)) {
                        $this->shakeListener->onSmallShakeEvent_0();
                        $this->vibration->vibrate_3($this->duration, 0, 0);
                    } else if (($damage < 1000)) {
                        $this->shakeListener->onMediumShakeEvent_0();
                        $this->vibration->vibrate_3(\JR::arith('MULTIPLY', $this->duration, 2), 0, 0);
                    } else if (($damage < 3000)) {
                        $this->shakeListener->onLargeShakeEvent_0();
                        $this->vibration->vibrate_3(\JR::arith('MULTIPLY', $this->duration, 4), 0, 0);
                    }
                }
            }
        }
    }
    public function createHudPaintable_0() {
        $buildingInfoHudPaintable = \org\allbinary\game\layer\building\BuildingInfoHudPaintable::getInstance_0();
        $buildingInfoHudPaintable->setBasicColorP_1($this->allBinaryGameLayerManagerP->getForegroundBasicColor_0());
        $buildingInfoHudPaintable->setRtsLayer_1($this);
        return $buildingInfoHudPaintable;
    }
    public function getHudPaintable_0() {
        $buildingInfoHudPaintable = \org\allbinary\game\layer\building\BuildingInfoHudPaintable::getInstance_0();
        return $buildingInfoHudPaintable;
    }
    public function getType_0() {
        return \org\allbinary\game\layer\building\BuildingLayer::getStaticType_0();
    }
    public static function getStaticType_0() {
        return 2;
    }
    public function getRotationAnimationInterface_0() {
        return parent::getRotationAnimationInterface_0();
    }
    public function setFrame_1($index) {
        parent::setFrame_1($index);
    }
}

\org\allbinary\game\layer\building\BuildingLayer::jclinit();

