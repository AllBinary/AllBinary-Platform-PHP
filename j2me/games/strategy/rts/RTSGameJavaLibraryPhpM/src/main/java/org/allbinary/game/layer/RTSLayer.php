<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer;

class RTSLayer extends \org\allbinary\game\multiplayer\layer\MultiPlayerGameLayer implements \org\allbinary\game\tick\TickableInterface, \org\allbinary\game\input\GameInputInterface, \org\allbinary\game\input\GameKeyEventSourceInterface, \org\allbinary\game\layer\RTSInterface, \org\allbinary\game\layer\PathFindingLayerInterface {
    public $debug = false;
    public $showMoreCaptionStates = false;
    public $inputProcessorArray = null;
    public $rtsLayer2LogHelper = null;
    public $waypointLogHelperP = null;
    public $waypoint2LogHelperP = null;
    public $waypointRunnableLogHelperP = null;
    public $rtsFormInput = null;
    public $verticleBuildAnimationInterface = null;
    public $rangeAnimation = null;
    public $initRangeAnimation = null;
    public $sensorRangeAnimation = null;
    public $initSensorRangeAnimation = null;
    public $baseAnimationInterface = null;
    public $buildFrameTimeHelper = null;
    public $buildAnimationInterface = null;
    public $animationInterface = null;
    public $initAnimationInterface = null;
    public $indexedButShouldBeRotationAnimationInterface = null;
    public $emptyAnimationInterface = null;
    public $destroyAnimationInterface = null;
    public $fireTimeHelper = null;
    public $rootName = null;
    public $hashtable = null;
    public $BUILD_VALUE = 0;
    public $geographicMapCellPositionAreaBase = null;
    public $healthInterface = null;
    public $level = 0;
    public $maxLevel = 0;
    public $hackVerticleBuild = 0;
    public $slightAngle = 0;
    public $percentCompleteP = 0;
    public $destroyed = false;
    public $selected = false;
    public $rtsLayerUtil = null;
    public $layerDistanceUtil = null;
    public static $jci_RTSLayer = false;
    public static $id = 0;
    public static $MAIN_INDEX = 0;
    public static $SECONDARY_INDEX = 1;

    public static function jclinit() {
        if (self::$jci_RTSLayer) {
            return;
        }
        self::$jci_RTSLayer = true;
    }

    public function initFields_RTSLayer() {
        $this->debug = true;
        $this->showMoreCaptionStates = $this->debug;
        $this->inputProcessorArray = \JR::newArray(\org\allbinary\game\input\InputFactory::getInstance_0()->MAX, null);
        $this->rtsLayer2LogHelper = \org\allbinary\game\layer\RTSLayer2LogHelper::getInstance_0();
        $this->waypointLogHelperP = \org\allbinary\game\layer\waypoint\WaypointLogHelper::getInstance_0();
        $this->waypoint2LogHelperP = \org\allbinary\game\layer\waypoint\Waypoint2LogHelper::getInstance_0();
        $this->waypointRunnableLogHelperP = \org\allbinary\game\layer\waypoint\WaypointRunnableLogHelper::getInstance_0();
        $this->buildFrameTimeHelper = (new \org\allbinary\time\TimeDelayHelper())->jinit_TimeDelayHelper_1(50);
        $this->fireTimeHelper = (new \org\allbinary\time\TimeDelayHelper())->jinit_TimeDelayHelper_1(700);
        $this->hashtable = \org\allbinary\logic\StdUtil::getInstance_0()->createHashtable_0();
        $this->BUILD_VALUE = 63;
        $this->healthInterface = \org\allbinary\game\health\Health::$NULL_HEALTH;
        $this->level = 1;
        $this->maxLevel = 1;
        $this->hackVerticleBuild = $this->BUILD_VALUE;
        $this->slightAngle = 0;
        $this->destroyed = false;
        $this->selected = false;
        $this->rtsLayerUtil = \org\allbinary\game\layer\RTSLayerUtil::getInstance_0();
        $this->layerDistanceUtil = \org\allbinary\math\LayerDistanceUtil::getInstance_0();
        return $this;
    }
    public static function createSimulatedInstance_1($remoteInfo) {
        $nullAnimationInterfaceFactoryInterface = \org\allbinary\animation\NullAnimationFactory::getFactoryInstance_0();
        $nullIndexedAnimationInterfaceFactoryInterface = \org\allbinary\animation\NullIndexedAnimationFactory::getFactoryInstance_0();
        return (new \org\allbinary\game\layer\RTSLayer())->jinit_RTSLayer_16(\org\allbinary\game\multiplayer\layer\RemoteInfo::$REMOTE_INFO, \org\allbinary\game\identification\GroupFactory::getInstance_0()->NULL_GROUP_ARRAY, \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, \org\allbinary\game\health\Health::$NULL_HEALTH, \org\allbinary\game\input\form\NullRTSFormInputFactory::getInstance_0(), $nullAnimationInterfaceFactoryInterface, $nullIndexedAnimationInterfaceFactoryInterface, $nullAnimationInterfaceFactoryInterface, $nullAnimationInterfaceFactoryInterface, $nullIndexedAnimationInterfaceFactoryInterface, \org\allbinary\animation\NullIndexedAnimationFactory::getFactoryInstance_0(), \org\allbinary\graphics\RectangleFactory::$SINGLETON, 0, 0, (new \org\allbinary\game\view\TileLayerPositionIntoViewPosition())->jinit_TileLayerPositionIntoViewPosition_0());
    }
    public function jinit_RTSLayer_16($remoteInfo, $groupInterface, $rootName, $name, $healthInterface, $rtsFormInput, $animationInterfaceFactoryInterface, $emptyAnimationInterfaceFactoryInterface, $baseAnimationInterfaceFactoryInterface, $buildAnimationInterfaceFactoryInterface, $verticleBuildAnimationInterfaceFactoryInterface, $proceduralAnimationInterfaceFactoryInterface, $rectangle, $x, $y, $viewPosition) {
        $this->jinit_MultiPlayerGameLayer_5($remoteInfo, $groupInterface, $name, $rectangle, $viewPosition);
        $this->initFields_RTSLayer();
        $this->initInputProcessors_0();
        $this->rootName = $rootName;
        $this->healthInterface = $healthInterface;
        $this->rtsFormInput = $rtsFormInput;
        $this->setPosition_3($x, $y, $this->z);
        $this->verticleBuildAnimationInterface = $verticleBuildAnimationInterfaceFactoryInterface->getInstance_1(0);
        $this->buildAnimationInterface = $buildAnimationInterfaceFactoryInterface->getInstance_1(0);
        $this->baseAnimationInterface = $baseAnimationInterfaceFactoryInterface->getInstance_1(0);
        $this->emptyAnimationInterface = $emptyAnimationInterfaceFactoryInterface->getInstance_1(0);
        $this->indexedButShouldBeRotationAnimationInterface = $animationInterfaceFactoryInterface->getInstance_1(0);
        $this->initAnimationInterface = $this->indexedButShouldBeRotationAnimationInterface;
        $this->destroyAnimationInterface = $proceduralAnimationInterfaceFactoryInterface->getInstanceAnimation_1($this->indexedButShouldBeRotationAnimationInterface);
        $animation = \org\allbinary\animation\NullAnimationFactory::getFactoryInstance_0()->getInstance_1(0);
        $this->rangeAnimation = $animation;
        $this->initRangeAnimation = $animation;
        $this->sensorRangeAnimation = $animation;
        $this->initSensorRangeAnimation = $animation;
        $this->animationInterface = $this->initAnimationInterface;
        $this->geographicMapCellPositionAreaBase = (new \org\allbinary\game\layer\GeographicMapCellPositionArea())->jinit_GeographicMapCellPositionArea_1($this);
        return $this;
    }
    public function setAllBinaryGameLayerManager_1($allBinaryGameLayerManager) {
        parent::setAllBinaryGameLayerManager_1($allBinaryGameLayerManager);
        $geographicMapCompositeInterface = $this->allBinaryGameLayerManagerP;
        $geographicMapInterface = $geographicMapCompositeInterface->getGeographicMapInterface_0()[0];
        $tiledLayer = $geographicMapInterface->getAllBinaryTiledLayer_0();
        $viewPosition2 = $this->getViewPosition_0();
        $viewPosition2->setTiledLayer_1($tiledLayer);
        $this->updateWaypointBehavior_1($geographicMapInterface);
    }
    public function updateWaypointBehavior_1($geographicMapInterface) {
        $this->geographicMapCellPositionAreaBase->update_1($geographicMapInterface);
    }
    public function construct_1($rtsPlayerLayerInterface) {
        \org\allbinary\view\event\ViewPositionEventHandler::getInstance_0()->addListener_1($this);
        $this->animationInterface = $this->buildAnimationInterface;
        $this->hackVerticleBuild = 0;
    }
    public function select_0() {
        $this->rangeAnimation = $this->initRangeAnimation;
        $this->sensorRangeAnimation = $this->initSensorRangeAnimation;
        $this->setSelected_1(true);
    }
    public function deselect_0() {
        $animation = \org\allbinary\animation\NullAnimationFactory::getFactoryInstance_0()->getInstance_1(0);
        $this->rangeAnimation = $animation;
        $this->sensorRangeAnimation = $animation;
        $this->setSelected_1(false);
    }
    public function setSelected_1($selected) {
        $this->selected = $selected;
    }
    public function isSelected_0() {
        return $this->selected;
    }
    public function getPercentComplete_0() {
        return $this->percentCompleteP;
    }
    public function getScrollSelectionForm_0() {
        return \org\allbinary\graphics\form\ScrollSelectionForm::getNullScrollSelectionForm_0();
    }
    public function initInputProcessors_0() {
        \org\allbinary\game\input\GameInputProcessorUtil::init_1($this->inputProcessorArray);
    }
    public function processBuiltTick_1($allBinaryLayerManager) {
        $this->animationInterface = $this->indexedButShouldBeRotationAnimationInterface;
    }
    public function processTick_1($allBinaryLayerManager) {
        try {
            if ($this->isCompleted_0()) {
                $this->processBuiltTick_1($allBinaryLayerManager);
            } else {
                $this->build_0();
            }
        } catch (\Throwable $jxN89349) {
            $jcN89349 = \JR::caught($jxN89349);
            if (($jcN89349 instanceof \java\lang\Exception)) {
                $e = $jcN89349;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'processTick', $e);
            } else {
                throw $jxN89349;
            }
        }
    }
    public function processInput_1($layerManager) {
    }
    public function reload_0() {
    }
    public function onMovement_1($trackingEvent) {
    }
    public function onMovementFound_1($trackingEvent) {
    }
    public function paint_1($graphics) {
        parent::paintFirst_1($graphics);
        $viewPosition = $this->getViewPosition_0();
        $viewX = $viewPosition->getX_0();
        $viewY = $viewPosition->getY_0();
        $this->getAnimationInterface_0()->paintXY_3($graphics, $viewX, $viewY);
    }
    public function damage_2($damage, $damageType) {
    }
    public function getSourceId_0() {
        return self::$id;
    }
    public function downgrade_0() {
        $this->rtsLayerUtil->downgrade_1($this);
    }
    public function upgrade_0() {
        $this->rtsLayerUtil->upgrade_1($this);
    }
    public function isCompleted_0() {
        if (($this->hackVerticleBuild < $this->BUILD_VALUE)) {
            return false;
        } else {
            return true;
        }
    }
    public function build_0() {
        if ($this->buildFrameTimeHelper->isTimeTNT_0()) {
            $this->animationInterface = $this->buildAnimationInterface;
            $this->verticleBuildAnimationInterface->nextFrame_0();
            $this->hackVerticleBuild = \JR::i32($this->hackVerticleBuild + 1);
        }
        $this->percentCompleteP = \JR::idiv(\JR::i32(100 * $this->hackVerticleBuild), $this->BUILD_VALUE);
        $this->getHudPaintable_0()->updateInfo_0();
    }
    public function isSelfUpgradeable_0() {
        return true;
    }
    public function getCost_0() {
        return $this->rtsLayerUtil->getCost_1($this);
    }
    public function getDowngradeCost_0() {
        return $this->rtsLayerUtil->getDowngradeCost_1($this);
    }
    public function getUpgradeCost_0() {
        return $this->rtsLayerUtil->getUpgradeCost_1($this);
    }
    public function isUpgradeable_0() {
        if (($this->getLevel_0() < $this->getMaxLevel_0())) {
            return true;
        } else {
            return false;
        }
    }
    public function isDowngradeable_0() {
        if (($this->getLevel_0() > 1)) {
            return true;
        } else {
            return false;
        }
    }
    public function getLevel_0() {
        return $this->level;
    }
    public function setLevel_1($level) {
        $this->level = $level;
    }
    public function getVerticleBuildAnimationInterface_0() {
        return $this->verticleBuildAnimationInterface;
    }
    public function getAnimationInterface_0() {
        return $this->animationInterface;
    }
    public function setAnimationInterface_1($animationInterface) {
        $this->animationInterface = $animationInterface;
    }
    public function setTarget_1($targetGameLayer) {
        $anotherTargetDistance = $this->layerDistanceUtil->getDistance_2($this, $targetGameLayer);
        $waypointBehaviorBase = $this->getWaypointBehavior_0();
        $waypointBehaviorBase->setTargetWithDistance_2($targetGameLayer, $anotherTargetDistance);
    }
    public function createHudPaintable_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function getHudPaintable_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function getMaxLevel_0() {
        return $this->maxLevel;
    }
    public function setMaxLevel_1($maxLevel) {
        $this->maxLevel = $maxLevel;
    }
    public function getHealthInterface_0() {
        return $this->healthInterface;
    }
    public function setHealthInterface_1($healthInterface) {
        $this->healthInterface = $healthInterface;
    }
    public function getRTSFormInput_0() {
        return $this->rtsFormInput;
    }
    public function isDestroyed_0() {
        return $this->destroyed;
    }
    public function setDestroyed_1($destroyed) {
        $this->destroyed = $destroyed;
        if ($this->isDestroyed_0()) {
            \org\allbinary\game\combat\destroy\DestroyedLayerProcessor::getInstance_0()->add_1($this);
            \org\allbinary\view\event\ViewPositionEventHandler::getInstance_0()->removeListener_1($this);
        }
    }
    public function getEndGeographicMapCellPositionList_0() {
        return $this->geographicMapCellPositionAreaBase->getOccupyingGeographicMapCellPositionList_0();
    }
    public function getGeographicMapCellPositionArea_0() {
        return $this->geographicMapCellPositionAreaBase;
    }
    public function shouldHandleStartSameAsEnd_0() {
        return true;
    }
    public function handleCost_1($ownerLayer) {
    }
    public function getWaypointBehavior_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function getParentLayer_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function getRTSLayer2LogHelper_0() {
        return $this->rtsLayer2LogHelper;
    }
    public function getWaypointLogHelper_0() {
        return $this->waypointLogHelperP;
    }
    public function getWaypoint2LogHelper_0() {
        return $this->waypoint2LogHelperP;
    }
    public function getWaypointRunnableLogHelper_0() {
        return $this->waypointRunnableLogHelperP;
    }
    public function shouldAddWaypointFromBuilding_0() {
        return false;
    }
    public function getCaptionAnimationHelper_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function isShowMoreCaptionStates_0() {
        return $this->showMoreCaptionStates;
    }
    public function init_2($geographicMapCellHistory, $geographicMapCellPositionBasicArrayList) {
    }
    public function getCurrentGeographicMapCellPosition_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function getTopLeftGeographicMapCellPosition_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function getMoveOutOfBuildAreaPath_1($geographicMapCellPosition) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function setClosestGeographicMapCellHistory_1($pathsList) {
    }
    public function teleportTo_1($geographicMapCellPosition) {
    }
    public function setLoad_1($resource) {
    }
    public function getSurroundingGeographicMapCellPositionList_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function trackTo_1($reason) {
    }
    public function trackToDXY_2($dx, $dy) {
    }
    public function isWaypointListEmptyOrOnlyTargets_0() {
        return false;
    }
    public function getTrackingEvent_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function buildingChase_2($allbinaryLayer, $cellPosition) {
        return false;
    }
    public function allStop_0() {
    }
    public static function getMinStaticType_0() {
        return 1;
    }
    public static function getMaxStaticType_0() {
        return 4;
    }
    public static function isRTSLayer_1($layerInterface) {
        if ((($layerInterface->getType_0() >= \org\allbinary\game\layer\RTSLayer::getMinStaticType_0()) && ($layerInterface->getType_0() <= \org\allbinary\game\layer\RTSLayer::getMaxStaticType_0()))) {
            return true;
        }
        return false;
    }
    public function implmentsTickableInterface_0() {
        return true;
    }
    public function implmentsGameInputInterface_0() {
        return true;
    }
    public function getRootName_0() {
        return $this->rootName;
    }
    public function getRotationAnimationInterface_0() {
        return $this->indexedButShouldBeRotationAnimationInterface;
    }
    public function setFrame_1($index) {
        $this->getRotationAnimationInterface_0()->setFrame_1($index);
    }
    public function setRotationAnimationInterface_1($rotationAnimationInterface) {
        $this->indexedButShouldBeRotationAnimationInterface = $rotationAnimationInterface;
    }
}

\org\allbinary\game\layer\RTSLayer::jclinit();

