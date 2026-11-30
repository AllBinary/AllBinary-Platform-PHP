<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input\form;

class WaypointRTSFormInput extends \org\allbinary\game\input\form\RTSFormInput {
    public $WAYPOINT_EVENT = null;
    public $dragToSpotGameNotificationEvent = null;
    public $spotTakenGameNotificationEvent = null;
    public $buildingCollisionGameNotificationEvent = null;
    public $roadCollisionGameNotificationEvent = null;
    public $newWaypointGameNotificationEvent = null;
    public $noMoneyGameNotificationEvent = null;
    public $isPrimaryWaypointCreator = false;
    public $stickyAssociatedRtsLayer = null;
    public static $jci_WaypointRTSFormInput = false;

    public static function jclinit() {
        if (self::$jci_WaypointRTSFormInput) {
            return;
        }
        self::$jci_WaypointRTSFormInput = true;
    }

    public function initFields_WaypointRTSFormInput() {
        $this->WAYPOINT_EVENT = (new \org\allbinary\game\layer\RTSLayerEvent())->jinit_RTSLayerEvent_1(\org\allbinary\game\layer\NullRTSLayer::$NULL_RTS_LAYER);
        $this->stickyAssociatedRtsLayer = \org\allbinary\game\layer\NullPathFindingLayer::$NULL_PATH_FINDING_LAYER;
        return $this;
    }
    public function jinit_WaypointRTSFormInput_2($groupInterface, $isPrimaryWaypointCreator) {
        $this->jinit_RTSFormInput_1($groupInterface);
        $this->initFields_WaypointRTSFormInput();
        $this->isPrimaryWaypointCreator = $isPrimaryWaypointCreator;
        $smallIntegerSingletonFactory = \org\allbinary\logic\math\SmallIntegerSingletonFactory::getInstance_0();
        $basicColorFactory = \org\allbinary\graphics\color\BasicColorFactory::getInstance_0();
        $this->dragToSpotGameNotificationEvent = (new \org\allbinary\game\layer\hud\event\GameNotificationEvent())->jinit_GameNotificationEvent_5($this, \org\allbinary\game\layer\RTSGameStrings::getInstance_0()->DRAG_TO_SPOT, $smallIntegerSingletonFactory->getAt_1(2), $basicColorFactory->WHITE, \org\allbinary\logic\java\bool\BooleanFactory::getInstance_0()->FALSE);
        $this->spotTakenGameNotificationEvent = (new \org\allbinary\game\layer\hud\event\GameNotificationEvent())->jinit_GameNotificationEvent_5($this, \org\allbinary\game\layer\RTSGameStrings::getInstance_0()->SPOT_TAKEN, $smallIntegerSingletonFactory->getAt_1(2), $basicColorFactory->WHITE, \org\allbinary\logic\java\bool\BooleanFactory::getInstance_0()->FALSE);
        $this->buildingCollisionGameNotificationEvent = (new \org\allbinary\game\layer\hud\event\GameNotificationEvent())->jinit_GameNotificationEvent_5($this, \org\allbinary\game\layer\RTSGameStrings::getInstance_0()->BUILDING_COLLISION, $smallIntegerSingletonFactory->getAt_1(2), $basicColorFactory->WHITE, \org\allbinary\logic\java\bool\BooleanFactory::getInstance_0()->FALSE);
        $this->roadCollisionGameNotificationEvent = (new \org\allbinary\game\layer\hud\event\GameNotificationEvent())->jinit_GameNotificationEvent_5($this, \org\allbinary\game\layer\RTSGameStrings::getInstance_0()->ROAD_COLLISION, $smallIntegerSingletonFactory->getAt_1(2), $basicColorFactory->WHITE, \org\allbinary\logic\java\bool\BooleanFactory::getInstance_0()->FALSE);
        $this->newWaypointGameNotificationEvent = (new \org\allbinary\game\layer\hud\event\GameNotificationEvent())->jinit_GameNotificationEvent_5($this, \org\allbinary\game\layer\RTSGameStrings::getInstance_0()->NEW_WAYPOINT, $smallIntegerSingletonFactory->getAt_1(2), $basicColorFactory->WHITE, \org\allbinary\logic\java\bool\BooleanFactory::getInstance_0()->FALSE);
        $this->noMoneyGameNotificationEvent = (new \org\allbinary\game\layer\hud\event\GameNotificationEvent())->jinit_GameNotificationEvent_5($this, \org\allbinary\game\layer\RTSGameStrings::getInstance_0()->NO_MONEY, $smallIntegerSingletonFactory->getAt_1(2), $basicColorFactory->WHITE, \org\allbinary\logic\java\bool\BooleanFactory::getInstance_0()->FALSE);
        return $this;
    }
    public function setAllBinaryGameLayerManager_1($allBinaryGameLayerManager) {
        parent::setAllBinaryGameLayerManager_1($allBinaryGameLayerManager);
        $geographicMapCompositeInterface = $allBinaryGameLayerManager;
        $geographicMapInterface = $geographicMapCompositeInterface->getGeographicMapInterface_0()[0];
        $this->dragToSpotGameNotificationEvent->setBasicColorP_1($geographicMapInterface->getForegroundBasicColor_0());
        $this->spotTakenGameNotificationEvent->setBasicColorP_1($geographicMapInterface->getForegroundBasicColor_0());
        $this->buildingCollisionGameNotificationEvent->setBasicColorP_1($geographicMapInterface->getForegroundBasicColor_0());
        $this->roadCollisionGameNotificationEvent->setBasicColorP_1($geographicMapInterface->getForegroundBasicColor_0());
        $this->newWaypointGameNotificationEvent->setBasicColorP_1($geographicMapInterface->getForegroundBasicColor_0());
        $this->noMoneyGameNotificationEvent->setBasicColorP_1($geographicMapInterface->getForegroundBasicColor_0());
    }
    public function processAtPoint_4($associatedRtsLayer, $rtsPlayerLayerInterface, $layerManager, $point) {
        parent::process_1($layerManager);
        if (($this->isStickyItemSelected_0() || (\JR::same($associatedRtsLayer, \org\allbinary\game\layer\special\CollidableDestroyableDamageableLayer::getNullInstance_0())))) {
            if (($this->isStickyItemSelected_0() && (\JR::same($associatedRtsLayer, \org\allbinary\game\layer\special\CollidableDestroyableDamageableLayer::getNullInstance_0())))) {
                $geographicMapCompositeInterface = $layerManager;
                $geographicMapInterface = $geographicMapCompositeInterface->getGeographicMapInterface_0()[0];
                $allBinaryTiledLayer = $geographicMapInterface->getAllBinaryTiledLayer_0();
                $x = \JR::i32($point->getX_0() + $allBinaryTiledLayer->getXP_0());
                $y = \JR::i32($point->getY_0() + $allBinaryTiledLayer->getYP_0());
                $geographicMapCellPosition = $geographicMapInterface->getCellPositionAtXY_2($x, $y);
                $this->processCellPosition_3($rtsPlayerLayerInterface, $layerManager, $geographicMapCellPosition);
            } else {
                if ((!$rtsPlayerLayerInterface->implmentsArtificialIntelligenceCompositeInterface_0())) {
                    \org\allbinary\game\layer\hud\event\GameNotificationEventHandler::getInstance_0()->fireEvent_1($this->dragToSpotGameNotificationEvent);
                }
            }
        } else {
            if ((!$rtsPlayerLayerInterface->implmentsArtificialIntelligenceCompositeInterface_0())) {
                \org\allbinary\game\layer\hud\event\GameNotificationEventHandler::getInstance_0()->fireEvent_1($this->spotTakenGameNotificationEvent);
            }
        }
    }
    public function processCellPosition_3($rtsPlayerLayerInterface, $layerManager, $geographicMapCellPosition) {
        $itemIndex = $this->getSelectedStickyItemIndex_0();
        if ((\JR::same($this->newUnconstructedRTSLayerInterfaceArray[$itemIndex], \org\allbinary\game\layer\special\CollidableDestroyableDamageableLayer::getNullInstance_0()))) {
            $this->newUnconstructedRTSLayerInterfaceArray[$itemIndex] = $this->getInstance_3($layerManager, $this->getSelectedStickyItem_0(), $geographicMapCellPosition);
        } else {
            $cellPoint = $geographicMapCellPosition->getPoint_0();
            $rtsLayer = $this->newUnconstructedRTSLayerInterfaceArray[$itemIndex];
            $rtsLayer->setPosition_3($cellPoint->getX_0(), $cellPoint->getY_0(), $rtsLayer->getZP_0());
            $geographicMapCompositeInterface = $rtsLayer->allBinaryGameLayerManagerP;
            $geographicMapInterface = $geographicMapCompositeInterface->getGeographicMapInterface_0()[0];
            $rtsLayer->geographicMapCellPositionAreaBase->update_1($geographicMapInterface);
        }
        $this->attemptBuild_4($rtsPlayerLayerInterface, $layerManager, $this->newUnconstructedRTSLayerInterfaceArray[$itemIndex], $itemIndex);
    }
    public function processStickyGameSpecific_5($associatedRtsLayer, $rtsPlayerLayerInterface, $layerManager, $item, $index) {
        $this->logUtil->putF_3(('Set Sticking Item: ' . \JR::str($item)), $this, 'processSticky');
        $this->setSelectedStickyItem_1($item);
        $this->setSelectedStickyItemIndex_1($index);
        $this->setStickyItemSelected_1(true);
        $this->stickyAssociatedRtsLayer = $associatedRtsLayer;
        $this->getHashtable_0()->put_2(\org\allbinary\layer\Layer::$ID, $associatedRtsLayer);
    }
    public function attemptBuild_4($rtsPlayerLayerInterface, $layerManager, $layerInterface, $itemIndex) {
        $this->logUtil->putF_3(('Layer: ' . \JR::str($layerInterface)), $this, 'attemptBuild');
        if (($layerInterface === null)) {
            $this->logUtil->put_4('Layer was null', $this, 'attemptBuild', (new \java\lang\Exception())->jinit_Exception_0());
            return false;
        }
        $geographicMapCellPositionArea = $layerInterface->geographicMapCellPositionAreaBase;
        $list = $geographicMapCellPositionArea->getOccupyingGeographicMapCellPositionList_0();
        if ((\org\allbinary\media\graphics\geography\map\drop\DropCellPositionHistory::getInstance_0()->anyCellPositionWithDrop_1($list) || \org\allbinary\game\layer\waypoint\WaypointCellPositionHistory::getInstance_0()->anyCellPositionWithDrop_1($list))) {
            $rtsPlayerLayerInterface->add_1(\org\allbinary\media\audio\ErrorSound::getInstance_0());
            if ((!$rtsPlayerLayerInterface->implmentsArtificialIntelligenceCompositeInterface_0())) {
                \org\allbinary\game\layer\hud\event\GameNotificationEventHandler::getInstance_0()->fireEvent_1($this->buildingCollisionGameNotificationEvent);
            }
            return false;
        }
        $geographicMapCompositeInterface = $layerManager;
        $geographicMapInterface = $geographicMapCompositeInterface->getGeographicMapInterface_0()[0];
        $raceTrackGeographicMapCellTypeFactory = $geographicMapInterface->getGeographicMapCellTypeFactory_0();
        $geographicMapCellType = null;
        $index = $list->size_0();
        for (; (\JR::preInc($index, -1, 'INT') >= 0); ) {
            $geographicMapCellType = $geographicMapInterface->getCellTypeAt_1($list->get_1($index));
            if ($raceTrackGeographicMapCellTypeFactory->isPath_1($geographicMapCellType)) {
                $rtsPlayerLayerInterface->add_1(\org\allbinary\media\audio\ErrorSound::getInstance_0());
                if ((!$rtsPlayerLayerInterface->implmentsArtificialIntelligenceCompositeInterface_0())) {
                    \org\allbinary\game\layer\hud\event\GameNotificationEventHandler::getInstance_0()->fireEvent_1($this->roadCollisionGameNotificationEvent);
                }
                return false;
            }
        }
        $cost = $layerInterface->getCost_0();
        $capital = $rtsPlayerLayerInterface->getCapital_0();
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1('Trying to Build: ');
        $stringBuffer->append_1($layerInterface->getName_0());
        $stringBuffer->append_1(' for: $');
        $stringBuffer->appendint_1($cost);
        $stringBuffer->append_1(' with ');
        $stringBuffer->appendint_1($capital->getTotalMoney_0());
        $this->logUtil->putF_3($stringBuffer->toString_0(), $this, 'attemptBuild');
        if (($cost <= $capital->getTotalMoney_0())) {
            $layerInterface->construct_1($rtsPlayerLayerInterface);
            $this->newUnconstructedRTSLayerInterfaceArray[$itemIndex] = \org\allbinary\game\layer\special\CollidableDestroyableDamageableLayer::getNullInstance_0();
            $capital->removeMoney_1($cost);
            \org\allbinary\game\layer\waypoint\WaypointCellPositionHistory::getInstance_0()->addList_2($list, $layerInterface);
            $geographicMapCellPosition = $geographicMapInterface->getCellPositionAtXY_2($layerInterface->getXP_0(), $layerInterface->getYP_0());
            $waypointLayer = $layerInterface;
            $this->addWayPoint_1($waypointLayer);
            $rtsPlayerGameInput = $rtsPlayerLayerInterface->getPlayerGameInput_0();
            $rtsPlayerGameInput->setSelectedRTSLayer_2($layerInterface, $geographicMapCellPosition);
            $advancedRTSPlayerLayerInterface = $rtsPlayerLayerInterface;
            $advancedRTSPlayerLayerInterface->getAdvancedPlayerOwnedRTSLayers_0()->addWaypoint_1($layerInterface);
            $layerManager->append_1($layerInterface);
            $waypointAvancedRTSGameLayer = $waypointLayer;
            $rtsPlayerLayerInterface->add_1($waypointAvancedRTSGameLayer->getWaypointBehavior_0()->getWaypoint_0()->getSound_0());
            if ((!$rtsPlayerLayerInterface->implmentsArtificialIntelligenceCompositeInterface_0())) {
                \org\allbinary\game\layer\hud\event\GameNotificationEventHandler::getInstance_0()->fireEvent_1($this->newWaypointGameNotificationEvent);
            }
            return true;
        } else {
            $rtsPlayerLayerInterface->add_1(\org\allbinary\media\audio\ErrorSound::getInstance_0());
            if ((!$rtsPlayerLayerInterface->implmentsArtificialIntelligenceCompositeInterface_0())) {
                \org\allbinary\game\layer\hud\event\GameNotificationEventHandler::getInstance_0()->fireEvent_1($this->noMoneyGameNotificationEvent);
            }
            return false;
        }
    }
    public function addWayPoint_1($layerInterface) {
        $stickyAssociatedAdvandedRtsLayer = $this->stickyAssociatedRtsLayer;
        $list = $stickyAssociatedAdvandedRtsLayer->getWaypointBehavior_0()->getOwnedWaypointList_0();
        \org\allbinary\game\layer\RTSLayerUtil::getInstance_0()->destroyAndClear_1($list);
        $list->add_1($layerInterface);
        if ($this->isPrimaryWaypointCreator) {
            \org\allbinary\game\input\form\PrimaryWaypointHelper::getInstance_0()->setWaypointLayer_1($layerInterface);
        }
        $this->WAYPOINT_EVENT->setRtsLayer_1($layerInterface);
        \org\allbinary\game\layer\waypoint\event\WaypointEventHandlerFactory::getInstance_1($layerInterface->getGroupInterface_0()[0])->fireEvent_1($this->WAYPOINT_EVENT);
    }
}

\org\allbinary\game\input\form\WaypointRTSFormInput::jclinit();

