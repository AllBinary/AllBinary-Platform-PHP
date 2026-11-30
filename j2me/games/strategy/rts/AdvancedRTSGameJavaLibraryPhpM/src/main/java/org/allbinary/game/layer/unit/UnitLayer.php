<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\unit;

class UnitLayer extends \org\allbinary\game\layer\AdvancedRTSGameLayer implements \org\allbinary\game\layer\building\event\BuildingEventListenerInterface, \org\allbinary\game\tracking\TrackingEventListenerInterface {
    public $basicColorFactory = null;
    public $groupCommonFactory = null;
    public $layerPartialCellPositionsUtil = null;
    public $layerDistanceUtil = null;
    public $angleFactory = null;
    public $cellPositionFactory = null;
    public $maxResourceLoad = 0;
    public $vehicleProperties = null;
    public $accelerationBasicDecimal = null;
    public $decelerationBasicDecimal = null;
    public $trackingEvent = null;
    public $damageFloaters = null;
    public $damageFloatersPaintableInterface = null;
    public $healthBar = null;
    public $moveSoundInterface = null;
    public $initResourceAnimation = null;
    public $resourceAnimation = null;
    public $initPathAnimation = null;
    public $pathAnimation = null;
    public $captionAnimationHelper = null;
    public $decalAnimation = null;
    public $waypointLayerInterfaceFactoryInterface = null;
    public $resourceLoad = 0;
    public $weaponRange = 0;
    public $rtsLogHelper = null;
    public $rotationAnimationInterfaceP = null;
    public $movementAngle = null;
    public $steeringInsideGeographicMapCellPosition = null;
    public $sensorGeographicMapCellPositionList = null;
    public $CAPITAL_EVENT = null;
    public static $jci_UnitLayer = false;
    public static $partialPositionList = null;
    public static $SENSOR_RANGE_MULTIPLIER = 6;
    public static $MOVE = 'Moving';

    public static function jclinit() {
        if (self::$jci_UnitLayer) {
            return;
        }
        self::$jci_UnitLayer = true;
        self::$partialPositionList = (new \org\allbinary\util\BasicArrayListS())->jinit_BasicArrayListS_1(4);
    }

    public function initFields_UnitLayer() {
        $this->basicColorFactory = \org\allbinary\graphics\color\BasicColorFactory::getInstance_0();
        $this->groupCommonFactory = \org\allbinary\game\identification\GroupCommonFactory::getInstance_0();
        $this->layerPartialCellPositionsUtil = \org\allbinary\game\layer\geographic\map\LayerPartialCellPositionsUtil::getInstance_0();
        $this->layerDistanceUtil = \org\allbinary\math\LayerDistanceUtil::getInstance_0();
        $this->angleFactory = \org\allbinary\math\AngleFactory::getInstance_0();
        $this->cellPositionFactory = \org\allbinary\graphics\CellPositionFactory::getInstance_0();
        $this->accelerationBasicDecimal = (new \org\allbinary\logic\math\BasicDecimal())->jinit_BasicDecimal_1(1600);
        $this->decelerationBasicDecimal = (new \org\allbinary\logic\math\BasicDecimal())->jinit_BasicDecimal_1(-1000);
        $this->resourceAnimation = \org\allbinary\animation\NullIndexedAnimationFactory::getFactoryInstance_0()->getInstance_1(0);
        $this->pathAnimation = \org\allbinary\animation\NullAnimationFactory::getFactoryInstance_0()->getInstance_1(0);
        $this->captionAnimationHelper = (new \org\allbinary\animation\caption\CaptionAnimationHelper())->jinit_CaptionAnimationHelper_5(\org\allbinary\animation\FeaturedAnimationInterfaceFactoryInterfaceFactory::getInstance_0()->get_1(\org\allbinary\game\layer\LayerCaptionResources::getInstance_0()->RESOURCE)->getInstance_1(0), -23, -25, 6, 0);
        $this->resourceLoad = 0;
        $this->rtsLogHelper = \org\allbinary\game\layer\RTSLayerLogHelper::getInstance_0();
        $this->movementAngle = $this->angleFactory->NOT_ANGLE;
        $this->steeringInsideGeographicMapCellPosition = \org\allbinary\media\graphics\geography\map\SimpleGeographicMapCellPositionFactory::$NULL_GEOGRAPHIC_MAP_CELL_POSITION;
        $this->sensorGeographicMapCellPositionList = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $this->CAPITAL_EVENT = (new \org\allbinary\game\layer\capital\event\CapitalEvent())->jinit_CapitalEvent_1($this);
        return $this;
    }
    public function jinit_UnitLayer_25($remoteInfo, $parentLayer, $advancedRTSProperties, $groupInterface, $rootName, $name, $vehicleProperties, $healthInterface, $maxResourceLoad, $moveSoundInterface, $waypointLayerInterfaceFactoryInterface, $animationInterfaceFactoryInterface, $emptyAnimationInterfaceFactoryInterface, $baseAnimationInterfaceFactoryInterface, $buildAnimationInterfaceFactoryInterface, $verticleBuildAnimationInterfaceFactoryInterface, $decalAnimationInterfaceFactoryInterface, $resourceAnimationInterfaceFactoryInterface, $proceduralAnimationInterfaceFactoryInterface, $rectangle, $direction, $x, $y, $z, $viewPosition) {
        $this->jinit_AdvancedRTSGameLayer_18($remoteInfo, $parentLayer, $advancedRTSProperties, $groupInterface, $rootName, $name, $healthInterface, (new \org\allbinary\game\input\form\WaypointRTSFormInput())->jinit_WaypointRTSFormInput_2($groupInterface, true), $animationInterfaceFactoryInterface, $emptyAnimationInterfaceFactoryInterface, $baseAnimationInterfaceFactoryInterface, $buildAnimationInterfaceFactoryInterface, $verticleBuildAnimationInterfaceFactoryInterface, $proceduralAnimationInterfaceFactoryInterface, $rectangle, $x, $y, $viewPosition);
        $this->initFields_UnitLayer();
        $this->setCollidableInferface_1((new \org\allbinary\game\layer\unit\CollidableUnitBehavior())->jinit_CollidableUnitBehavior_1(true));
        $this->waypointLayerInterfaceFactoryInterface = $waypointLayerInterfaceFactoryInterface;
        $this->maxResourceLoad = \JN::shortValue_0($maxResourceLoad);
        $this->moveSoundInterface = $moveSoundInterface;
        if (\org\allbinary\game\configuration\feature\Features::getInstance_0()->isFeature_1(\org\allbinary\game\configuration\feature\GameFeatureFactory::getInstance_0()->DAMAGE_FLOATERS)) {
            $this->damageFloaters = (new \org\allbinary\game\combat\damage\PtsDamageFloaters())->jinit_PtsDamageFloaters_1($this);
            $this->damageFloatersPaintableInterface = $this->damageFloaters;
        } else {
            $this->damageFloatersPaintableInterface = \org\allbinary\graphics\paint\NullPaintable::getInstance_0();
            $this->damageFloaters = (new \org\allbinary\game\combat\damage\DamageFloaters())->jinit_DamageFloaters_0();
        }
        if (\org\allbinary\game\configuration\feature\Features::getInstance_0()->isFeature_1(\org\allbinary\game\configuration\feature\GameFeatureFactory::getInstance_0()->HEALTH_BARS)) {
            $this->healthBar = (new \org\allbinary\game\health\HealthBar())->jinit_HealthBar_4($this, $this->getHealthInterface_0(), (new \org\allbinary\game\health\HealthBarTwodAnimation())->jinit_HealthBarTwodAnimation_2($this, \org\allbinary\game\graphics\hud\BasicHudFactory::getInstance_0()->BOTTOMLEFT), -1);
        } else {
            $this->healthBar = \org\allbinary\graphics\paint\NullPaintable::getInstance_0();
        }
        $this->decalAnimation = $decalAnimationInterfaceFactoryInterface->getInstance_1(0);
        $this->initResourceAnimation = $resourceAnimationInterfaceFactoryInterface->getInstance_1(0);
        $this->initResourceAnimation->setFrameByDirection_1($direction);
        $this->decalAnimation->setFrameByDirection_1($direction);
        $this->rotationAnimationInterfaceP = $this->indexedButShouldBeRotationAnimationInterface;
        $this->rotationAnimationInterfaceP->setFrameByDirection_1($direction);
        $this->setMaxLevel_1(12);
        $this->vehicleProperties = $vehicleProperties;
        $this->trackingEvent = (new \org\allbinary\game\tracking\TrackingEvent())->jinit_TrackingEvent_1($this);
        $this->initPathAnimation = (new \org\allbinary\game\layer\PathAnimation())->jinit_PathAnimation_2($this, \org\allbinary\game\layer\LinePathRelativeAnimation::getInstance_0());
        return $this;
    }
    public function setAllBinaryGameLayerManager_1($allBinaryGameLayerManager) {
        parent::setAllBinaryGameLayerManager_1($allBinaryGameLayerManager);
        $this->initPathAnimation->setAllBinaryGameLayerManager_1($allBinaryGameLayerManager);
    }
    public function updateWaypointBehavior_1($geographicMapInterface) {
        $hashtable = \org\allbinary\logic\StdUtil::getInstance_0()->createHashtable_0();
        $hashtable->put_2($this->groupCommonFactory->ID, $this->getGroupInterface_0());
        $hashtable->put_2(\org\allbinary\layer\Layer::$ID, $this);
        $hashtable->put_2(\org\allbinary\game\layer\AllBinaryGameLayerManager::$ID, $this->allBinaryGameLayerManagerP);
        $this->setWaypointBehavior_1((new \org\allbinary\game\layer\unit\UnitWaypointBehavior2())->jinit_UnitWaypointBehavior2_2($this, $this->waypointLayerInterfaceFactoryInterface->getNextInstance_4($hashtable, $this->x, $this->y, $this->z)));
        $features = \org\allbinary\game\configuration\feature\Features::getInstance_0();
        $waypoint = (\org\allbinary\J2MEUtil::isHTML_0() ? (new \org\allbinary\game\layer\waypoint\MultipassNoCacheWaypoint())->jinit_MultipassNoCacheWaypoint_2($this, \org\allbinary\media\audio\AttackSound::getInstance_0()) : (new \org\allbinary\game\layer\waypoint\NoCacheWaypoint())->jinit_NoCacheWaypoint_2($this, \org\allbinary\media\audio\AttackSound::getInstance_0()));
        $this->getWaypointBehavior_0()->setWaypoint_1($waypoint);
        parent::updateWaypointBehavior_1($geographicMapInterface);
        $this->initRangeHack_0();
    }
    public function construct_1($rtsPlayerLayerInterface) {
        parent::construct_1($rtsPlayerLayerInterface);
        \org\allbinary\game\tracking\TrackingEventHandler::getInstance_0()->addListenerInterface_1($this);
        \org\allbinary\game\layer\waypoint\event\WaypointEventHandlerFactory::getInstance_1($this->getGroupInterface_0()[0])->addListenerInterface_1($this->getUnitWaypointBehavior_0());
        \org\allbinary\game\layer\building\event\BuildingEventHandler::getInstance_0()->addListenerInterface_1($this);
        $this->getUnitWaypointBehavior_0()->setCurrentPathGeographicMapCellPosition_1($this->getCurrentGeographicMapCellPosition_0());
        $this->updateSensorGeographicMapCellPositionList_0();
        $this->getUnitWaypointBehavior_0()->setLastPathGeographicMapCellPosition_1($this->getUnitWaypointBehavior_0()->getCurrentPathGeographicMapCellPosition_0());
    }
    public function updateSensorGeographicMapCellPositionList_0() {
        if (\org\allbinary\game\input\form\VisibleCellPositionsSingleton::getInstance_0()->shouldProcess_0()) {
            $currentGeographicMapCellPosition = $this->getCurrentGeographicMapCellPosition_0();
            $this->sensorGeographicMapCellPositionList->clear_0();
            $this->sensorGeographicMapCellPositionList->add_1($currentGeographicMapCellPosition);
            $sensorRange = \JR::i32($this->weaponRange * self::$SENSOR_RANGE_MULTIPLIER);
            $geographicMapCompositeInterface = $this->allBinaryGameLayerManagerP;
            $geographicMapInterface = $geographicMapCompositeInterface->getGeographicMapInterface_0()[0];
            $tiledLayer = $geographicMapInterface->getAllBinaryTiledLayer_0();
            $totalCells = \JR::idiv((\JR::idiv($sensorRange, $tiledLayer->getCellHeight_0())), 2);
            $geographicMapCellPositionFactory = $geographicMapInterface->getGeographicMapCellPositionFactory_0();
            $column = $currentGeographicMapCellPosition->getColumn_0();
            $row = $currentGeographicMapCellPosition->getRow_0();
            $lastColumn = \JR::i32($column + $totalCells);
            $lastRow = \JR::i32($row + $totalCells);
            if (($lastColumn > $tiledLayer->getColumns_0())) {
                $lastColumn = $tiledLayer->getColumns_0();
            }
            if (($lastRow > $tiledLayer->getRows_0())) {
                $lastRow = $tiledLayer->getRows_0();
            }
            $firstColumn = \JR::i32($column - $totalCells);
            $firstRow = \JR::i32($row - $totalCells);
            if (($firstColumn < 0)) {
                $firstColumn = 0;
            }
            if (($firstRow < 0)) {
                $firstRow = 0;
            }
            $index = \JR::i32($lastColumn - 1);
            for (; ($index >= $firstColumn); $index = \JR::i32($index - 1)) {
                $index2 = \JR::i32($lastRow - 1);
                for (; ($index2 >= $firstRow); $index2 = \JR::i32($index2 - 1)) {
                    $geographicMapCellPosition = $geographicMapCellPositionFactory->getAt_2($index, $index2);
                    if ((!$this->sensorGeographicMapCellPositionList->contains_1($geographicMapCellPosition))) {
                        $this->sensorGeographicMapCellPositionList->add_1($geographicMapCellPosition);
                    }
                }
            }
        }
    }
    public function getSensorGeographicMapCellPositionList_0() {
        return $this->sensorGeographicMapCellPositionList;
    }
    public function select_0() {
        $this->pathAnimation = $this->initPathAnimation;
        parent::select_0();
    }
    public function deselect_0() {
        $this->pathAnimation = \org\allbinary\animation\NullAnimationFactory::getFactoryInstance_0()->getInstance_1(0);
        parent::deselect_0();
    }
    public function setSelected_1($selected) {
        parent::setSelected_1($selected);
        if ($selected) {
            if ($this->debug) {
                $this->rtsLogHelper = \org\allbinary\game\layer\RTSLayerSelectedLogHelper::getInstance_0();
            }
            $this->rtsLayer2LogHelper = \org\allbinary\game\layer\RTSLayer2SelectedLogHelper::getInstance_0();
        } else {
            if ($this->debug) {
                $this->rtsLogHelper = \org\allbinary\game\layer\RTSLayerLogHelper::getInstance_0();
            }
            $this->rtsLayer2LogHelper = \org\allbinary\game\layer\RTSLayer2LogHelper::getInstance_0();
        }
    }
    public function setClosestGeographicMapCellHistory_1($pathsList) {
        $this->rtsLogHelper->setClosestGeographicMapCellHistory_2($this, $pathsList);
        $closestIndex = -1;
        $shortestDistance = \java\lang\Integer::$MAX_VALUE;
        $currentDistance = \java\lang\Integer::$MAX_VALUE;
        $index = \JR::i32($pathsList->size_0() - 1);
        for (; ($index >= 0); $index = \JR::i32($index - 1)) {
            $geographicMapCellPositionBasicArrayList = $pathsList->get_1($index);
            $geographicMapCellPosition = $geographicMapCellPositionBasicArrayList->get_1(\JR::i32($geographicMapCellPositionBasicArrayList->size_0() - 1));
            $currentDistance = $this->layerDistanceUtil->getDistanceAt_2($this, $geographicMapCellPosition->getMidPoint_0());
            if (($currentDistance < $shortestDistance)) {
                $shortestDistance = $currentDistance;
                $closestIndex = $index;
            }
        }
        if (($closestIndex >= 0)) {
            $geographicMapCellPositionBasicArrayList = $pathsList->get_1($closestIndex);
            $geographicMapCellPosition = $geographicMapCellPositionBasicArrayList->get_1(0);
            $this->teleportTo_1($geographicMapCellPosition);
        }
    }
    public function init_2($geographicMapCellHistory, $geographicMapCellPositionBasicArrayList) {
        $geographicMapCellHistory->trackAll_1($geographicMapCellPositionBasicArrayList);
    }
    public function onMovement_1($trackingEvent) {
        try {
            $layerInterface = $trackingEvent->getLayerInterface_0();
            if ((!\JR::same($layerInterface->getGroupInterface_0()[0], $this->getGroupInterface_0()[0]))) {
                $this->getUnitWaypointBehavior_0()->getPossibleTargetList_0()->add_1($layerInterface);
                $layerInterface->onMovementFound_1($this->getTrackingEvent_0());
            }
        } catch (\Throwable $jxN107128) {
            $jcN107128 = \JR::caught($jxN107128);
            if (($jcN107128 instanceof \java\lang\Exception)) {
                $e = $jcN107128;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'onMovement', $e);
            } else {
                throw $jxN107128;
            }
        }
    }
    public function onMovementFound_1($trackingEvent) {
        $layerInterface = $trackingEvent->getLayerInterface_0();
        if ((!\JR::same($layerInterface->getGroupInterface_0()[0], $this->getGroupInterface_0()[0]))) {
            $this->getUnitWaypointBehavior_0()->getPossibleTargetList_0()->add_1($layerInterface);
        }
    }
    public function initRangeHack_0() {
        $basicWeaponPart = $this->getPartInterfaceArray_0()[0];
        $weaponProperties = $basicWeaponPart->getWeaponProperties_0();
        $this->weaponRange = $weaponProperties->getRange_0();
        $this->initRangeAnimation = \org\allbinary\animation\vector\AdjustedCircleAnimation::createW_4($this->weaponRange, $this->weaponRange, $this->getWidth_0(), $this->basicColorFactory->GREEN);
        $sensorRange = \JR::i32($this->weaponRange * self::$SENSOR_RANGE_MULTIPLIER);
        $this->initSensorRangeAnimation = \org\allbinary\animation\vector\AdjustedCircleAnimation::createW_4($sensorRange, $sensorRange, $this->getWidth_0(), $this->basicColorFactory->RED);
        $this->getUnitWaypointBehavior_0()->initRange_1($this->weaponRange);
        $this->fireTimeHelper->delay = (\JR::i32($weaponProperties->getReloadTime_0()));
    }
    public function processBuiltTick_1($allBinaryLayerManager) {
        if ((!$this->getHealthInterface_0()->isAlive_0())) {
            if ($this->isReadyForExplosion_0()) {
                $currentFrame = $this->destroyAnimationInterface->getFrame_0();
                $size = \JR::arith('MINUS', $this->destroyAnimationInterface->getSize_0(), 1);
                if (($currentFrame == $size)) {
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
                $this->setReadyForExplosion_1(true);
            }
        } else {
            parent::processBuiltTick_1($allBinaryLayerManager);
        }
        $this->captionAnimationHelper->tick_0();
        $this->getUnitWaypointBehavior_0()->processTick_1($allBinaryLayerManager);
    }
    public function teleportTo_1($geographicMapCellPosition) {
        $point = $geographicMapCellPosition->getMidPoint_0();
        $this->setPosition_3(\JR::i32($point->getX_0() - $this->getHalfWidth_0()), \JR::i32($point->getY_0() - $this->getHalfHeight_0()), $this->z);
    }
    public function getCurrentGeographicMapCellPosition_0() {
        $geographicMapCompositeInterface = $this->allBinaryGameLayerManagerP;
        $geographicMapInterface = $geographicMapCompositeInterface->getGeographicMapInterface_0()[0];
        $geographicMapCellPosition = $geographicMapInterface->getCellPositionAtXY_2(\JR::arith('PLUS', $this->x, $this->getHalfWidth_0()), \JR::arith('PLUS', $this->y, $this->getHalfHeight_0()));
        $raceTrackGeographicMap = $geographicMapInterface;
        if ((!$raceTrackGeographicMap->isValid_1($geographicMapCellPosition))) {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1(('Position is not really on the map: ' . \JR::str($geographicMapCellPosition))));
        }
        return $geographicMapCellPosition;
    }
    public function fire_2($layerManager, $gameKeyEvent) {
        if ($this->fireTimeHelper->isTimeTNT_0()) {
            $this->fireAll_1($layerManager);
        } else {
            $this->reload_0();
        }
    }
    public function left_0() {
        $this->initResourceAnimation->previousRotation_0();
        $this->decalAnimation->previousRotation_0();
        $this->rotationAnimationInterfaceP->previousRotation_0();
    }
    public function right_0() {
        $this->initResourceAnimation->nextRotation_0();
        $this->decalAnimation->nextRotation_0();
        $this->rotationAnimationInterfaceP->nextRotation_0();
    }
    public function down_0() {
        $velocityProperties = $this->getVehicleProperties_0()->getVelocityProperties_0();
        if ((!$velocityProperties->isOverXYMaxForwardVelocity_0())) {
            $this->accelerate_1($this->decelerationBasicDecimal);
        }
    }
    public function up_0() {
        $velocityProperties = $this->getVehicleProperties_0()->getVelocityProperties_0();
        if ((!$velocityProperties->isOverXYMaxForwardVelocity_0())) {
            $this->accelerate_1($this->accelerationBasicDecimal);
        }
    }
    public function initInputProcessors_0() {
        $this->inputProcessorArray[\javax\microedition\lcdui\Canvas::$RIGHT] = (new \org\allbinary\game\layer\special\SpecialRightGameInputProcessor())->jinit_SpecialRightGameInputProcessor_1($this);
        $this->inputProcessorArray[\javax\microedition\lcdui\Canvas::$LEFT] = (new \org\allbinary\game\layer\special\SpecialLeftGameInputProcessor())->jinit_SpecialLeftGameInputProcessor_1($this);
        $this->inputProcessorArray[\javax\microedition\lcdui\Canvas::$KEY_NUM0] = (new \org\allbinary\game\layer\special\SpecialFireGameInputProcessor())->jinit_SpecialFireGameInputProcessor_1($this);
        $this->inputProcessorArray[\javax\microedition\lcdui\Canvas::$KEY_POUND] = $this->inputProcessorArray[\javax\microedition\lcdui\Canvas::$KEY_NUM0];
        $this->inputProcessorArray[\javax\microedition\lcdui\Canvas::$DOWN] = (new \org\allbinary\game\layer\special\SpecialDownGameInputProcessor())->jinit_SpecialDownGameInputProcessor_1($this);
        $this->inputProcessorArray[\javax\microedition\lcdui\Canvas::$UP] = (new \org\allbinary\game\layer\special\SpecialUpGameInputProcessor())->jinit_SpecialUpGameInputProcessor_1($this);
        parent::initInputProcessors_0();
    }
    public function processInput_1($layerManager) {
        $list = $this->getGameKeyEventList_0();
        $size = $list->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $anyType = $list->get_1($index);
            $key = \org\allbinary\game\input\event\GameKeyEventUtil::getKey_1($anyType);
            $this->inputProcessorArray[$key]->processEvent_2($layerManager, \org\allbinary\game\input\event\GameKeyEvent::$NONE);
        }
        $list->clear_0();
        $this->groundFriction_0();
        $this->move_0();
    }
    public function accelerate_1($accelerate) {
        $this->getVehicleProperties_0()->getVelocityProperties_0()->addVelocityi_3($accelerate->getUnscaled_0(), $this->rotationAnimationInterfaceP->getAngleInfoP_0()->getAngle_0(), 90);
    }
    public function fireAll_1($layerManager) {
        $angleInfo = $this->rotationAnimationInterfaceP->getAngleInfoP_0();
        $angle = \JR::d2i((\JR::arith('PLUS', $angleInfo->getAngle_0(), $this->slightAngle)));
        $this->hashtable->put_2(\org\allbinary\logic\math\SmallIntegerSingletonFactory::getInstance_0()->getAt_1(1), \org\allbinary\logic\math\SmallIntegerSingletonFactory::getInstance_0()->getAt_1(\JR::d2i(\org\allbinary\math\AngleFactory::getInstance_0()->getAt_1($angle)->getValue_0())));
        $salvoInterface = $this->getPartInterfaceArray_0()[0];
        $salvoInterface->process_3($layerManager, \JR::i16($angle), \JR::i16(90));
    }
    public function downgrade_0() {
        if (($this->getLevel_0() > 1)) {
            parent::downgrade_0();
        }
    }
    public function upgrade_0() {
        parent::upgrade_0();
        $this->initRangeHack_0();
    }
    public function groundFriction_0() {
        $vehicleFrictionProperties = $this->getVehicleProperties_0()->getVehicleFrictionProperties_0();
        $this->getVehicleProperties_0()->getVehicleFrictionProperties_0()->friction_2($this->getVehicleProperties_0()->getVelocityProperties_0(), $vehicleFrictionProperties->getTireFrictionNominator_0());
    }
    public function trackTo_1($reason) {
        $waypointBehaviorBase = $this->waypointBehaviorBase;
        $nextUnvisitedPathGeographicMapCellPosition = $waypointBehaviorBase->getNextUnvisitedPathGeographicMapCellPosition_0();
        $point = $nextUnvisitedPathGeographicMapCellPosition->getMidPoint_0();
        $dx = \JR::i32((\JR::i32($this->getXP_0() + $this->getHalfWidth_0())) - $point->getX_0());
        $dy = \JR::i32((\JR::i32($this->getYP_0() + $this->getHalfHeight_0())) - $point->getY_0());
        $this->rtsLogHelper->trackTo_5($this, $nextUnvisitedPathGeographicMapCellPosition, $dx, $dy, $reason);
        $this->trackToDXY_2($dx, $dy);
    }
    public function trackToDXY_2($dx, $dy) {
        $angleOfTarget = 0;
        $this->trackToDXYTargetAngle_3($dx, $dy, $angleOfTarget);
    }
    public function turnTo_3($dx, $dy, $targetAngle) {
        $waypointBehaviorBase = $this->waypointBehaviorBase;
        $nextUnvisitedPathGeographicMapCellPosition = $waypointBehaviorBase->getNextUnvisitedPathGeographicMapCellPosition_0();
        $evading = false;
        if ((\JR::same($this->getUnitWaypointBehavior_0()->getSensorAction_0(), \org\allbinary\game\layer\SensorActionFactory::getInstance_0()->EVADE))) {
            $this->rtsLogHelper->evade_1($this);
            $evading = true;
            $targetAngle = \JR::i32($targetAngle + 180);
        }
        $angleInfo = $this->rotationAnimationInterfaceP->getAngleInfoP_0();
        $angle = \org\allbinary\math\FrameUtil::getInstance_0()->adjustAngleToFrameAngle_1(\JR::i32($angleInfo->getAngle_0() - 270));
        $this->rtsLogHelper->turnTo_8($this, $dx, $dy, $angleInfo, $angle, $this->movementAngle, $evading, $targetAngle);
        $gameKeyEventFactory = \org\allbinary\game\input\event\GameKeyEventFactory::getInstance_0();
        if ((($dx == 0) && ($dy == 0))) {
            $this->rtsLogHelper->doneMoving_1($this);
            return true;
        } else if (((\JR::d2i($this->movementAngle->getValue_0())) == $angle)) {
            if ((($dx > 0) && (\JR::same($this->movementAngle, $this->angleFactory->LEFT)))) {
                $this->rtsLogHelper->movingLeft_1($this);
                return false;
            }
            if ((($dx < 0) && (\JR::same($this->movementAngle, $this->angleFactory->RIGHT)))) {
                $this->rtsLogHelper->movingRight_1($this);
                return false;
            }
            if ((($dy > 0) && (\JR::same($this->movementAngle, $this->angleFactory->UP)))) {
                $this->rtsLogHelper->movingUp_1($this);
                return false;
            }
            if ((($dy < 0) && (\JR::same($this->movementAngle, $this->angleFactory->DOWN)))) {
                $this->rtsLogHelper->movingDown_1($this);
                return false;
            }
            $this->rtsLogHelper->currentMoveEnded_1($this);
            if (((\JR::same($this->movementAngle, $this->angleFactory->LEFT)) || (\JR::same($this->movementAngle, $this->angleFactory->RIGHT)))) {
                $this->handleDeltalY_2($dx, $dy);
            } else if (((\JR::same($this->movementAngle, $this->angleFactory->UP)) || (\JR::same($this->movementAngle, $this->angleFactory->DOWN)))) {
                $this->handleDeltalX_2($dx, $dy);
            }
            return true;
        } else {
            if ((!\JR::same($nextUnvisitedPathGeographicMapCellPosition, \org\allbinary\media\graphics\geography\map\SimpleGeographicMapCellPositionFactory::$NULL_GEOGRAPHIC_MAP_CELL_POSITION))) {
                if (($this->steeringInsideGeographicMapCellPosition !== $nextUnvisitedPathGeographicMapCellPosition)) {
                    if (((\java\lang\Math::abs_1($dx) > \java\lang\Math::abs_1($dy)) && ($dy != 0))) {
                        $this->handleDeltalY_2($dx, $dy);
                    } else if (($dx != 0)) {
                        $this->handleDeltalX_2($dx, $dy);
                    } else {
                        $this->handleDeltalY_2($dx, $dy);
                    }
                }
                $deltaAngle2 = \JR::arith('MINUS', $this->movementAngle->getValue_0(), $angle);
                if (($deltaAngle2 > 0)) {
                    $this->rtsLogHelper->rotateRight_1($this);
                    $this->getGameKeyEventList_0()->add_1($gameKeyEventFactory->getInstanceForKey_2($this, \javax\microedition\lcdui\Canvas::$RIGHT));
                } else {
                    $this->rtsLogHelper->rotateLeft_1($this);
                    $this->getGameKeyEventList_0()->add_1($gameKeyEventFactory->getInstanceForKey_2($this, \javax\microedition\lcdui\Canvas::$LEFT));
                }
                return true;
            } else {
                $this->rtsLogHelper->noRotation_1($this);
            }
            return false;
        }
    }
    public function handleDeltalX_2($dx, $dy) {
        $waypointBehaviorBase = $this->waypointBehaviorBase;
        $nextUnvisitedPathGeographicMapCellPosition = $waypointBehaviorBase->getNextUnvisitedPathGeographicMapCellPosition_0();
        if (($dx > 0)) {
            $this->movementAngle = $this->angleFactory->LEFT;
            $this->steeringInsideGeographicMapCellPosition = $nextUnvisitedPathGeographicMapCellPosition;
        } else {
            $this->movementAngle = $this->angleFactory->RIGHT;
            $this->steeringInsideGeographicMapCellPosition = $nextUnvisitedPathGeographicMapCellPosition;
        }
        $this->rtsLogHelper->handle_2($this, $this->movementAngle);
    }
    public function handleDeltalY_2($dx, $dy) {
        $waypointBehaviorBase = $this->waypointBehaviorBase;
        $nextUnvisitedPathGeographicMapCellPosition = $waypointBehaviorBase->getNextUnvisitedPathGeographicMapCellPosition_0();
        if (($dy > 0)) {
            $this->movementAngle = $this->angleFactory->UP;
            $this->steeringInsideGeographicMapCellPosition = $nextUnvisitedPathGeographicMapCellPosition;
        } else {
            $this->movementAngle = $this->angleFactory->DOWN;
            $this->steeringInsideGeographicMapCellPosition = $nextUnvisitedPathGeographicMapCellPosition;
        }
        $this->rtsLogHelper->handle_2($this, $this->movementAngle);
    }
    public function trackToDXYTargetAngle_3($dx, $dy, $targetAngle) {
        $list = $this->getUnitWaypointBehavior_0()->getSteeringVisitorList_0();
        if (($list->size_0() > 0)) {
            $index = \JR::i32($list->size_0() - 1);
            for (; ($index >= 0); $index = \JR::i32($index - 1)) {
                $steeringVisitor = $list->get_1($index);
                $anyType = $steeringVisitor->visit_1($this);
                if (($anyType === null)) {
                    $list->removeAt_1($index);
                }
            }
            $this->fireOrMove_0();
        } else if ((!$this->turnTo_3($dx, $dy, $targetAngle))) {
            $this->fireOrMove_0();
        }
    }
    public function fireOrMove_0() {
        $gameKeyEventFactory = \org\allbinary\game\input\event\GameKeyEventFactory::getInstance_0();
        if ($this->getUnitWaypointBehavior_0()->needToMove_0()) {
            $this->rtsLayer2LogHelper->steeringUp_1($this);
            if (($this->showMoreCaptionStates && (!$this->captionAnimationHelper->isShowing_0()))) {
                $this->captionAnimationHelper->update_2(self::$MOVE, $this->basicColorFactory->GREEN);
            }
            $this->getGameKeyEventList_0()->add_1($gameKeyEventFactory->getInstanceForKey_2($this, \javax\microedition\lcdui\Canvas::$UP));
        } else {
            $this->captionAnimationHelper->update_2(\org\allbinary\string\CommonPhoneStrings::getInstance_0()->FIRE, $this->basicColorFactory->RED);
            $this->rtsLayer2LogHelper->steeringFireOrStop_1($this);
            $this->allStop_0();
            $this->getGameKeyEventList_0()->add_1($gameKeyEventFactory->getInstanceForKey_2($this, \javax\microedition\lcdui\Canvas::$KEY_NUM0));
            \org\allbinary\game\tracking\TrackingEventHandler::getInstance_0()->fireEvent_1($this->getTrackingEvent_0());
        }
    }
    public function move_0() {
        try {
            $velocityProperties = $this->getVehicleProperties_0()->getVelocityProperties_0();
            $velocityXScaled = $velocityProperties->getVelocityXBasicDecimalP_0()->getScaled_0();
            $velocityYScaled = $velocityProperties->getVelocityYBasicDecimalP_0()->getScaled_0();
            $this->getUnitWaypointBehavior_0()->move_0();
            if ((($velocityXScaled != 0) || ($velocityYScaled != 0))) {
                $this->getUnitWaypointBehavior_0()->setMoving_1(true);
                $geographicMapCompositeInterface = $this->allBinaryGameLayerManagerP;
                $geographicMapInterface = $geographicMapCompositeInterface->getGeographicMapInterface_0()[0];
                $this->layerPartialCellPositionsUtil->getAllDXY_5($geographicMapInterface, $this, \JR::i32($velocityXScaled), \JR::i32($velocityYScaled), \org\allbinary\game\layer\unit\UnitLayer::getPartialpositionlist_0());
                $cellPosition = \org\allbinary\media\graphics\geography\map\drop\DropCellPositionHistory::getInstance_0()->getCellPositionWithDrop_1(\org\allbinary\game\layer\unit\UnitLayer::getPartialpositionlist_0());
                if ((\JR::same($cellPosition, $this->cellPositionFactory->NONE))) {
                    $tiledLayer = $geographicMapInterface->getAllBinaryTiledLayer_0();
                    $tiledLayerUtil = \org\allbinary\game\layer\TiledLayerUtil::getInstance_0();
                    $x = \JR::arith('PLUS', $this->x, \JR::i32($velocityXScaled));
                    $y = \JR::arith('PLUS', $this->y, \JR::i32($velocityYScaled));
                    $x = $tiledLayerUtil->keepOnMapX_3($tiledLayer, $x, $this->getWidth_0());
                    $y = $tiledLayerUtil->keepOnMapY_3($tiledLayer, $y, $this->getHeight_0());
                    $this->setPosition_3($x, $y, $this->z);
                } else {
                    $allbinaryLayer = \org\allbinary\media\graphics\geography\map\drop\DropCellPositionHistory::getInstance_0()->getLayerInterface_1($cellPosition);
                    $this->getUnitWaypointBehavior_0()->setMovingFromStopped_1(false);
                    $this->getUnitWaypointBehavior_0()->addBuildingChase_2($allbinaryLayer, $cellPosition);
                }
            }
            if ($this->getUnitWaypointBehavior_0()->isMoving_0()) {
                \org\allbinary\game\tracking\TrackingEventHandler::getInstance_0()->fireEvent_1($this->getTrackingEvent_0());
            } else {
                $this->getUnitWaypointBehavior_0()->setMovingFromStopped_1(false);
            }
            if (($this->getUnitWaypointBehavior_0()->isMovingFromStopped_0() && $this->isVisible_0())) {
                \org\allbinary\media\audio\SecondaryPlayerQueueFactory::getInstance_0()->add_1($this->moveSoundInterface);
            }
        } catch (\Throwable $jxN116790) {
            $jcN116790 = \JR::caught($jxN116790);
            if (($jcN116790 instanceof \java\lang\Exception)) {
                $e = $jcN116790;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'move', $e);
            } else {
                throw $jxN116790;
            }
        }
    }
    public function allStop_0() {
        $velocityProperties = $this->getVehicleProperties_0()->getVelocityProperties_0();
        $velocityProperties->getVelocityXBasicDecimalP_0()->setint_1(0);
        $velocityProperties->getVelocityYBasicDecimalP_0()->setint_1(0);
    }
    public function paint_1($graphics) {
        if ($this->isVisible_0()) {
            parent::paint_1($graphics);
            $viewPosition = $this->getViewPosition_0();
            $viewX = $viewPosition->getX_0();
            $viewY = $viewPosition->getY_0();
            $this->decalAnimation->paintXY_3($graphics, $viewX, $viewY);
            $this->rangeAnimation->paintXY_3($graphics, $viewX, $viewY);
            $this->sensorRangeAnimation->paintXY_3($graphics, $viewX, $viewY);
            $this->damageFloatersPaintableInterface->paint_1($graphics);
            $this->healthBar->paint_1($graphics);
            $this->captionAnimationHelper->paintXY_3($graphics, $viewX, $viewY);
            $this->pathAnimation->paintXY_3($graphics, $viewX, $viewY);
            $this->resourceAnimation->paintXY_3($graphics, $viewX, $viewY);
        }
    }
    public function onBuildingEvent_1($event) {
        $buildingLayer = $event->getRtsLayer_0();
        $this->getUnitWaypointBehavior_0()->moveAwayFromBuilding_1($buildingLayer);
    }
    public function getVehicleProperties_0() {
        return $this->vehicleProperties;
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
    public function setDestroyed_1($destroyed) {
        $this->logUtil->putF_3($this->commonStrings->START, $this, 'setDestroyed');
        parent::setDestroyed_1($destroyed);
        if ($this->isDestroyed_0()) {
            \org\allbinary\game\layer\waypoint\event\WaypointEventHandlerFactory::getInstance_1($this->getGroupInterface_0()[0])->removeListener_1($this->getUnitWaypointBehavior_0());
            \org\allbinary\game\tracking\TrackingEventHandler::getInstance_0()->removeListener_1($this);
            \org\allbinary\game\layer\building\event\BuildingEventHandler::getInstance_0()->removeListener_1($this);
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
    public function getLoad_0() {
        return $this->resourceLoad;
    }
    public function clearResourceAnimation_0() {
        $this->resourceAnimation = \org\allbinary\animation\NullIndexedAnimationFactory::getFactoryInstance_0()->getInstance_1(0);
    }
    public function setLoad_1($resource) {
        if (($resource > 0)) {
            $this->resourceAnimation = $this->initResourceAnimation;
        } else {
            $this->clearResourceAnimation_0();
        }
        $this->resourceLoad = $resource;
    }
    public function addLoad_1($resource) {
        $this->resourceLoad = \JR::i32($this->resourceLoad + $resource);
    }
    public function handleCost_1($ownerLayer) {
        if (($this->getLoad_0() > 0)) {
            $this->CAPITAL_EVENT->setValue_1($this->getLoad_0());
            \org\allbinary\game\layer\capital\event\CapitalEventHandlerFactory::getInstance_1($ownerLayer->getGroupInterface_0()[0])->fireEvent_1($this->CAPITAL_EVENT);
            $this->setLoad_1(0);
        }
    }
    public function createHudPaintable_0() {
        $rtsLayerHudPaintable = \org\allbinary\game\layer\RTSLayerHudPaintable::getInstance_0();
        $rtsLayerHudPaintable->setBasicColorP_1($this->allBinaryGameLayerManagerP->getForegroundBasicColor_0());
        $rtsLayerHudPaintable->setRtsLayer_1($this);
        return $rtsLayerHudPaintable;
    }
    public function getHudPaintable_0() {
        $rtsLayerHudPaintable = \org\allbinary\game\layer\RTSLayerHudPaintable::getInstance_0();
        return $rtsLayerHudPaintable;
    }
    public function getType_0() {
        return 1;
    }
    public static function getStaticType_0() {
        return 1;
    }
    public function getUnitWaypointBehavior_0() {
        return $this->getWaypointBehavior_0();
    }
    public function getTrackingEvent_0() {
        return $this->trackingEvent;
    }
    public function getCaptionAnimationHelper_0() {
        return $this->captionAnimationHelper;
    }
    public function isSelfUpgradeable_0() {
        return false;
    }
    public function getMaxResourceLoad_0() {
        return $this->maxResourceLoad;
    }
    public static function getPartialpositionlist_0() {
        return self::$partialPositionList;
    }
}

\org\allbinary\game\layer\unit\UnitLayer::jclinit();

