<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input\form;

class BuildingAdvancedRTSFormInput extends \org\allbinary\game\input\form\BuildingRTSFormInput {
    public $atLeastOneHouseGameNotificationEvent = null;
    public $BUILD_BUILDING_RTS_LAYER_EVENT = null;
    public static $jci_BuildingAdvancedRTSFormInput = false;

    public static function jclinit() {
        if (self::$jci_BuildingAdvancedRTSFormInput) {
            return;
        }
        self::$jci_BuildingAdvancedRTSFormInput = true;
    }

    public function initFields_BuildingAdvancedRTSFormInput() {
        $this->BUILD_BUILDING_RTS_LAYER_EVENT = (new \org\allbinary\game\layer\RTSLayerEvent())->jinit_RTSLayerEvent_1(\org\allbinary\game\layer\NullPathFindingLayer::$NULL_PATH_FINDING_LAYER);
        return $this;
    }
    public function jinit_BuildingAdvancedRTSFormInput_2($groupInterface, $isUnitProducer) {
        $this->jinit_BuildingRTSFormInput_2($groupInterface, $isUnitProducer);
        $this->initFields_BuildingAdvancedRTSFormInput();
        $basicColorFactory = \org\allbinary\graphics\color\BasicColorFactory::getInstance_0();
        $this->atLeastOneHouseGameNotificationEvent = (new \org\allbinary\game\layer\hud\event\GameNotificationEvent())->jinit_GameNotificationEvent_5($this, 'Build At Least One House First', \org\allbinary\logic\math\SmallIntegerSingletonFactory::getInstance_0()->getAt_1(2), $basicColorFactory->WHITE, \org\allbinary\logic\java\bool\BooleanFactory::getInstance_0()->FALSE);
        return $this;
    }
    public function setAllBinaryGameLayerManager_1($allBinaryGameLayerManager) {
        parent::setAllBinaryGameLayerManager_1($allBinaryGameLayerManager);
        $geographicMapCompositeInterface = $allBinaryGameLayerManager;
        $geographicMapInterface = $geographicMapCompositeInterface->getGeographicMapInterface_0()[0];
        $this->atLeastOneHouseGameNotificationEvent->setBasicColorP_1($geographicMapInterface->getForegroundBasicColor_0());
    }
    public function isPositionBlocked_0() {
        if ((\org\allbinary\media\graphics\geography\map\drop\DropCellPositionHistory::getInstance_0()->isCellPositionWithDrop_1($this->getSelectedGeographicCellPosition_0()) || \org\allbinary\game\layer\waypoint\WaypointCellPositionHistory::getInstance_0()->isCellPositionWithDrop_1($this->getSelectedGeographicCellPosition_0()))) {
            return true;
        } else {
            return false;
        }
    }
    public function isBuildAttemptValid_2($rtsPlayerLayerInterface, $layerInterface) {
        $advancedRTSPlayerLayerInterface = $rtsPlayerLayerInterface;
        $advancedPlayerOwnedRTSLayers = $advancedRTSPlayerLayerInterface->getAdvancedPlayerOwnedRTSLayers_0();
        $totalHouses = $advancedPlayerOwnedRTSLayers->getHouseList_0()->size_0();
        if ((($totalHouses < 1) && (\JS::indexOf_1($layerInterface->getName_0(), ' House') < 0))) {
            $rtsPlayerLayerInterface->add_1(\org\allbinary\media\audio\ErrorSound::getInstance_0());
            if ((!$rtsPlayerLayerInterface->implmentsArtificialIntelligenceCompositeInterface_0())) {
                \org\allbinary\game\layer\hud\event\GameNotificationEventHandler::getInstance_0()->fireEvent_1($this->atLeastOneHouseGameNotificationEvent);
            }
            return false;
        }
        return parent::isBuildAttemptValid_2($rtsPlayerLayerInterface, $layerInterface);
    }
    public function add_3($rtsPlayerLayerInterface, $layerManager, $layerInterface) {
        $this->BUILD_BUILDING_RTS_LAYER_EVENT->setRtsLayer_1($layerInterface);
        \org\allbinary\game\layer\building\event\BuildingEventHandler::getInstance_0()->fireEvent_1($this->BUILD_BUILDING_RTS_LAYER_EVENT);
        if (($rtsPlayerLayerInterface)->isLocalPlayer_0()) {
            \org\allbinary\game\layer\building\event\LocalPlayerBuildingEventHandler::getInstance_0()->fireEvent_1($this->BUILD_BUILDING_RTS_LAYER_EVENT);
        }
        parent::add_3($rtsPlayerLayerInterface, $layerManager, $layerInterface);
    }
}

\org\allbinary\game\input\form\BuildingAdvancedRTSFormInput::jclinit();

