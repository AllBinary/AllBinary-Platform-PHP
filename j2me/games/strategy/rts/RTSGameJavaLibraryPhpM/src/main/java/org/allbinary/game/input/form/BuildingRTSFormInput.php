<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input\form;

class BuildingRTSFormInput extends \org\allbinary\game\input\form\RTSFormInput {
    public $isUnitProducer = false;
    public $buildOnPathGameNotificationEvent = null;
    public $spotTakenGameNotificationEvent = null;
    public $selectBuildSpotGameNotificationEvent = null;
    public $roadCollisionGameNotificationEvent = null;
    public $noMoneyGameNotificationEvent = null;
    public $buildingCollisionGameNotificationEvent = null;
    public $structureToCloseCollisionGameNotificationEvent = null;
    public $buildingGameNotificationEvent = null;
    public $mapEdgeGameNotificationEvent = null;
    public $dropCellPositionHistory = null;
    public static $jci_BuildingRTSFormInput = false;

    public static function jclinit() {
        if (self::$jci_BuildingRTSFormInput) {
            return;
        }
        self::$jci_BuildingRTSFormInput = true;
    }

    public function initFields_BuildingRTSFormInput() {
        $this->dropCellPositionHistory = \org\allbinary\media\graphics\geography\map\drop\DropCellPositionHistory::getInstance_0();
        return $this;
    }
    public function jinit_BuildingRTSFormInput_2($groupInterface, $isUnitProducer) {
        $this->jinit_RTSFormInput_1($groupInterface);
        $this->initFields_BuildingRTSFormInput();
        $this->isUnitProducer = $isUnitProducer;
        $smallIntegerSingletonFactory = \org\allbinary\logic\math\SmallIntegerSingletonFactory::getInstance_0();
        $basicColorFactory = \org\allbinary\graphics\color\BasicColorFactory::getInstance_0();
        $this->buildOnPathGameNotificationEvent = (new \org\allbinary\game\layer\hud\event\GameNotificationEvent())->jinit_GameNotificationEvent_5($this, \org\allbinary\game\layer\RTSGameStrings::getInstance_0()->BUILD_ON_PATH, $smallIntegerSingletonFactory->getAt_1(2), $basicColorFactory->PINK, \org\allbinary\logic\java\bool\BooleanFactory::getInstance_0()->FALSE);
        $this->spotTakenGameNotificationEvent = (new \org\allbinary\game\layer\hud\event\GameNotificationEvent())->jinit_GameNotificationEvent_5($this, \org\allbinary\game\layer\RTSGameStrings::getInstance_0()->SPOT_TAKEN, $smallIntegerSingletonFactory->getAt_1(2), $basicColorFactory->PINK, \org\allbinary\logic\java\bool\BooleanFactory::getInstance_0()->FALSE);
        $this->selectBuildSpotGameNotificationEvent = (new \org\allbinary\game\layer\hud\event\GameNotificationEvent())->jinit_GameNotificationEvent_5($this, \org\allbinary\game\layer\RTSGameStrings::getInstance_0()->SELECT_BUILD_SPOT, $smallIntegerSingletonFactory->getAt_1(2), $basicColorFactory->PINK, \org\allbinary\logic\java\bool\BooleanFactory::getInstance_0()->FALSE);
        $this->roadCollisionGameNotificationEvent = (new \org\allbinary\game\layer\hud\event\GameNotificationEvent())->jinit_GameNotificationEvent_5($this, \org\allbinary\game\layer\RTSGameStrings::getInstance_0()->ROAD_COLLISION, $smallIntegerSingletonFactory->getAt_1(2), $basicColorFactory->PINK, \org\allbinary\logic\java\bool\BooleanFactory::getInstance_0()->FALSE);
        $this->noMoneyGameNotificationEvent = (new \org\allbinary\game\layer\hud\event\GameNotificationEvent())->jinit_GameNotificationEvent_5($this, \org\allbinary\game\layer\RTSGameStrings::getInstance_0()->NO_MONEY, $smallIntegerSingletonFactory->getAt_1(2), $basicColorFactory->PINK, \org\allbinary\logic\java\bool\BooleanFactory::getInstance_0()->FALSE);
        $this->buildingCollisionGameNotificationEvent = (new \org\allbinary\game\layer\hud\event\GameNotificationEvent())->jinit_GameNotificationEvent_5($this, \org\allbinary\game\layer\RTSGameStrings::getInstance_0()->BUILDING_COLLISION, $smallIntegerSingletonFactory->getAt_1(2), $basicColorFactory->PINK, \org\allbinary\logic\java\bool\BooleanFactory::getInstance_0()->FALSE);
        $this->structureToCloseCollisionGameNotificationEvent = (new \org\allbinary\game\layer\hud\event\GameNotificationEvent())->jinit_GameNotificationEvent_5($this, \org\allbinary\game\layer\RTSGameStrings::getInstance_0()->STRUCTURE_TO_CLOSE, $smallIntegerSingletonFactory->getAt_1(2), $basicColorFactory->PINK, \org\allbinary\logic\java\bool\BooleanFactory::getInstance_0()->FALSE);
        $this->buildingGameNotificationEvent = (new \org\allbinary\game\layer\hud\event\GameNotificationEvent())->jinit_GameNotificationEvent_5($this, \org\allbinary\game\layer\RTSGameStrings::getInstance_0()->BUILDING, $smallIntegerSingletonFactory->getAt_1(2), $basicColorFactory->PINK, \org\allbinary\logic\java\bool\BooleanFactory::getInstance_0()->FALSE);
        $this->mapEdgeGameNotificationEvent = (new \org\allbinary\game\layer\hud\event\GameNotificationEvent())->jinit_GameNotificationEvent_5($this, \org\allbinary\game\layer\RTSGameStrings::getInstance_0()->MAP_EDGE, $smallIntegerSingletonFactory->getAt_1(2), $basicColorFactory->PINK, \org\allbinary\logic\java\bool\BooleanFactory::getInstance_0()->FALSE);
        return $this;
    }
    public function setAllBinaryGameLayerManager_1($allBinaryGameLayerManager) {
        parent::setAllBinaryGameLayerManager_1($allBinaryGameLayerManager);
        $geographicMapCompositeInterface = $allBinaryGameLayerManager;
        $geographicMapInterface = $geographicMapCompositeInterface->getGeographicMapInterface_0()[0];
        $this->buildOnPathGameNotificationEvent->setBasicColorP_1($geographicMapInterface->getForegroundBasicColor_0());
        $this->spotTakenGameNotificationEvent->setBasicColorP_1($geographicMapInterface->getForegroundBasicColor_0());
        $this->selectBuildSpotGameNotificationEvent->setBasicColorP_1($geographicMapInterface->getForegroundBasicColor_0());
        $this->roadCollisionGameNotificationEvent->setBasicColorP_1($geographicMapInterface->getForegroundBasicColor_0());
        $this->noMoneyGameNotificationEvent->setBasicColorP_1($geographicMapInterface->getForegroundBasicColor_0());
        $this->buildingCollisionGameNotificationEvent->setBasicColorP_1($geographicMapInterface->getForegroundBasicColor_0());
        $this->structureToCloseCollisionGameNotificationEvent->setBasicColorP_1($geographicMapInterface->getForegroundBasicColor_0());
        $this->buildingGameNotificationEvent->setBasicColorP_1($geographicMapInterface->getForegroundBasicColor_0());
        $this->mapEdgeGameNotificationEvent->setBasicColorP_1($geographicMapInterface->getForegroundBasicColor_0());
    }
    public function processGameSpecific_5($associatedRtsLayer, $rtsPlayerLayerInterface, $layerManager, $item, $itemIndex) {
        parent::process_1($layerManager);
        $this->buildFromMotionInput_4($rtsPlayerLayerInterface, $layerManager, $item, $itemIndex);
    }
    public function isPositionBlocked_0() {
        return $this->dropCellPositionHistory->isCellPositionWithDrop_1($this->getSelectedGeographicCellPosition_0());
    }
    public function isDemoLocked_1($item) {
        $factoryItem = $item;
        $layerInterfaceFactoryInterface = $factoryItem->getLayerInterfaceFactoryInterface_0();
        if ((\org\allbinary\logic\system\security\licensing\LockedUtil::getInstance_0()->isLocked_0() && $layerInterfaceFactoryInterface->isDemoLocked_0())) {
            return true;
        } else {
            return false;
        }
    }
    public function buildFromMotionInput_4($rtsPlayerLayerInterface, $layerManager, $item, $itemIndex) {
        $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->logUtil->putF_3($commonStrings->START, $this, 'buildFromMotionInput');
        if (($layerManager === null)) {
            throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
        }
        $geographicMapCompositeInterface = $layerManager;
        $geographicMapInterface = $geographicMapCompositeInterface->getGeographicMapInterface_0()[0];
        if ($this->isDemoLocked_1($item)) {
            $rtsPlayerLayerInterface->add_1(\org\allbinary\media\audio\ErrorSound::getInstance_0());
            \org\allbinary\logic\system\security\licensing\LockedFeatureNotificationUtil::getInstance_0()->fireWithColor_1($geographicMapInterface->getForegroundBasicColor_0());
            return;
        }
        $geographicMapCellPosition = $this->getSelectedGeographicCellPosition_0();
        if ((!\JR::same($geographicMapCellPosition, \org\allbinary\media\graphics\geography\map\SimpleGeographicMapCellPositionFactory::$NULL_GEOGRAPHIC_MAP_CELL_POSITION))) {
            if ((!$this->isPositionBlocked_0())) {
                $geographicMapCellType = $geographicMapInterface->getCellTypeAt_1($geographicMapCellPosition);
                $raceTrackGeographicMapCellTypeFactory = $geographicMapInterface->getGeographicMapCellTypeFactory_0();
                if ((!$raceTrackGeographicMapCellTypeFactory->isPath_1($geographicMapCellType))) {
                    if ((\JR::same($this->newUnconstructedRTSLayerInterfaceArray[$itemIndex], \org\allbinary\game\layer\special\CollidableDestroyableDamageableLayer::getNullInstance_0()))) {
                        $this->newUnconstructedRTSLayerInterfaceArray[$itemIndex] = $this->getInstance_3($layerManager, $item, $geographicMapCellPosition);
                    } else {
                        $positionedLayer = $this->newUnconstructedRTSLayerInterfaceArray[$itemIndex];
                        $cellPoint = $geographicMapCellPosition->getPoint_0();
                        $positionedLayer->setPosition_3($cellPoint->getX_0(), $cellPoint->getY_0(), $cellPoint->getZ_0());
                        $positionedLayer->geographicMapCellPositionAreaBase->update_1($geographicMapInterface);
                    }
                    $rtsLayer = $this->newUnconstructedRTSLayerInterfaceArray[$itemIndex];
                    $this->attemptBuild_4($rtsPlayerLayerInterface, $layerManager, $rtsLayer, $itemIndex);
                } else {
                    $rtsPlayerLayerInterface->add_1(\org\allbinary\media\audio\ErrorSound::getInstance_0());
                    if ((!$rtsPlayerLayerInterface->implmentsArtificialIntelligenceCompositeInterface_0())) {
                        \org\allbinary\game\layer\hud\event\GameNotificationEventHandler::getInstance_0()->fireEvent_1($this->buildOnPathGameNotificationEvent);
                    }
                }
            } else {
                $rtsPlayerLayerInterface->add_1(\org\allbinary\media\audio\ErrorSound::getInstance_0());
                if ((!$rtsPlayerLayerInterface->implmentsArtificialIntelligenceCompositeInterface_0())) {
                    \org\allbinary\game\layer\hud\event\GameNotificationEventHandler::getInstance_0()->fireEvent_1($this->spotTakenGameNotificationEvent);
                }
            }
        } else {
            $rtsPlayerLayerInterface->add_1(\org\allbinary\media\audio\ErrorSound::getInstance_0());
            if ((!$rtsPlayerLayerInterface->implmentsArtificialIntelligenceCompositeInterface_0())) {
                \org\allbinary\game\layer\hud\event\GameNotificationEventHandler::getInstance_0()->fireEvent_1($this->selectBuildSpotGameNotificationEvent);
            }
        }
    }
    public function attemptBuild_4($rtsPlayerLayerInterface, $layerManager, $layerInterface, $itemIndex) {
        $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('Layer: ')->append_1(\org\allbinary\logic\string\StringUtil::getInstance_0()->toString_1($layerInterface))->toString_0(), $this, 'attemptBuild');
        $geographicMapCellPositionArea = $layerInterface->geographicMapCellPositionAreaBase;
        $occupyList = $geographicMapCellPositionArea->getOccupyingGeographicMapCellPositionList_0();
        if ((!$this->isBuildAttemptValid_2($rtsPlayerLayerInterface, $layerInterface))) {
            return false;
        }
        $geographicMapCellType = null;
        $index = \JR::i32($occupyList->size_0() - 1);
        for (; ($index >= 0); $index = \JR::i32($index - 1)) {
            $geographicMapCompositeInterface = $layerManager;
            $geographicMapInterface = $geographicMapCompositeInterface->getGeographicMapInterface_0()[0];
            $geographicMapCellType = $geographicMapInterface->getCellTypeAt_1($occupyList->get_1($index));
            $raceTrackGeographicMapCellTypeFactory = $geographicMapInterface->getGeographicMapCellTypeFactory_0();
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
            $this->add_3($rtsPlayerLayerInterface, $layerManager, $layerInterface);
            return true;
        } else {
            $rtsPlayerLayerInterface->add_1(\org\allbinary\media\audio\ErrorSound::getInstance_0());
            if ((!$rtsPlayerLayerInterface->implmentsArtificialIntelligenceCompositeInterface_0())) {
                \org\allbinary\game\layer\hud\event\GameNotificationEventHandler::getInstance_0()->fireEvent_1($this->noMoneyGameNotificationEvent);
            }
            return false;
        }
    }
    public function isBuildAttemptValid_2($rtsPlayerLayerInterface, $layerInterface) {
        $geographicMapCellPositionArea = $layerInterface->geographicMapCellPositionAreaBase;
        $occupyList = $geographicMapCellPositionArea->getOccupyingGeographicMapCellPositionList_0();
        if ($this->dropCellPositionHistory->anyCellPositionWithDrop_1($occupyList)) {
            $rtsPlayerLayerInterface->add_1(\org\allbinary\media\audio\ErrorSound::getInstance_0());
            if ((!$rtsPlayerLayerInterface->implmentsArtificialIntelligenceCompositeInterface_0())) {
                \org\allbinary\game\layer\hud\event\GameNotificationEventHandler::getInstance_0()->fireEvent_1($this->buildingCollisionGameNotificationEvent);
            }
            return false;
        }
        if (($this->isUnitProducer && $this->dropCellPositionHistory->anyCellPositionWithDrop_1($geographicMapCellPositionArea->getSurroundingGeographicMapCellPositionList_0()))) {
            $rtsPlayerLayerInterface->add_1(\org\allbinary\media\audio\ErrorSound::getInstance_0());
            if ((!$rtsPlayerLayerInterface->implmentsArtificialIntelligenceCompositeInterface_0())) {
                \org\allbinary\game\layer\hud\event\GameNotificationEventHandler::getInstance_0()->fireEvent_1($this->structureToCloseCollisionGameNotificationEvent);
            }
            return false;
        } else {
            if ($this->isSurroundingCellsOffMap_1($layerInterface)) {
                $rtsPlayerLayerInterface->add_1(\org\allbinary\media\audio\ErrorSound::getInstance_0());
                if ((!$rtsPlayerLayerInterface->implmentsArtificialIntelligenceCompositeInterface_0())) {
                    \org\allbinary\game\layer\hud\event\GameNotificationEventHandler::getInstance_0()->fireEvent_1($this->mapEdgeGameNotificationEvent);
                }
                return false;
            }
        }
        return true;
    }
    public function add_3($rtsPlayerLayerInterface, $layerManager, $layerInterface) {
        $geographicMapCellPositionArea = $layerInterface->geographicMapCellPositionAreaBase;
        $occupyList = $geographicMapCellPositionArea->getOccupyingGeographicMapCellPositionList_0();
        $this->dropCellPositionHistory->addAll_2($occupyList, $layerInterface);
        $rtsPlayerGameInput = $rtsPlayerLayerInterface->getPlayerGameInput_0();
        $rtsPlayerGameInput->setSelectedRTSLayer_2($layerInterface, $this->getSelectedGeographicCellPosition_0());
        $layerManager->append_1($layerInterface);
        $rtsPlayerLayerInterface->add_1(\org\allbinary\media\audio\BuildingSound::getInstance_0());
        if ((!$rtsPlayerLayerInterface->implmentsArtificialIntelligenceCompositeInterface_0())) {
            \org\allbinary\game\layer\hud\event\GameNotificationEventHandler::getInstance_0()->fireEvent_1($this->buildingGameNotificationEvent);
        }
    }
    public function isSurroundingCellsOffMap_1($layerInterface) {
        $geographicMapCellPositionArea = $layerInterface->geographicMapCellPositionAreaBase;
        $occupyList = $geographicMapCellPositionArea->getOccupyingGeographicMapCellPositionList_0();
        $surroundList = $geographicMapCellPositionArea->getSurroundingGeographicMapCellPositionList_0();
        $occupySize = $occupyList->size_0();
        $surroundSize = $surroundList->size_0();
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1('occupySize: ');
        $stringBuffer->appendint_1($occupySize);
        $stringBuffer->append_1(' surroundSize: ');
        $stringBuffer->appendint_1($surroundSize);
        $stringBuffer->append_1(' surroundList: ');
        $stringBuffer->append_1(\org\allbinary\logic\string\StringUtil::getInstance_0()->toString_1($surroundList));
        $this->logUtil->putF_3($stringBuffer->toString_0(), $this, 'isSurroundingCellsOffMap');
        $isSurroundOffMap = false;
        if ((($occupySize == 1) && ($surroundSize != 8))) {
            $isSurroundOffMap = true;
        } else if ((($occupySize == 4) && ($surroundSize != 12))) {
            $isSurroundOffMap = true;
        }
        if ((($occupySize == 0) || $isSurroundOffMap)) {
            return true;
        } else {
            return false;
        }
    }
}

\org\allbinary\game\input\form\BuildingRTSFormInput::jclinit();

