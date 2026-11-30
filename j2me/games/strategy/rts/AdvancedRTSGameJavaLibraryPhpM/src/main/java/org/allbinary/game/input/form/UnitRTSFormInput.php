<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input\form;

class UnitRTSFormInput extends \org\allbinary\game\input\form\RTSFormInput {
    public $noMoneyGameNotificationEvent = null;
    public $newUnitGameNotificationEvent = null;
    public static $jci_UnitRTSFormInput = false;
    public static $DECAL_ID = null;

    public static function jclinit() {
        if (self::$jci_UnitRTSFormInput) {
            return;
        }
        self::$jci_UnitRTSFormInput = true;
        self::$DECAL_ID = \org\allbinary\logic\math\SmallIntegerSingletonFactory::getInstance_0()->getAt_1(23);
    }

    public function initFields_UnitRTSFormInput() {
        return $this;
    }
    public function jinit_UnitRTSFormInput_1($groupInterface) {
        $this->jinit_RTSFormInput_1($groupInterface);
        $this->initFields_UnitRTSFormInput();
        $smallIntegerSingletonFactory = \org\allbinary\logic\math\SmallIntegerSingletonFactory::getInstance_0();
        $basicColorFactory = \org\allbinary\graphics\color\BasicColorFactory::getInstance_0();
        $this->noMoneyGameNotificationEvent = (new \org\allbinary\game\layer\hud\event\GameNotificationEvent())->jinit_GameNotificationEvent_5($this, \org\allbinary\game\layer\RTSGameStrings::getInstance_0()->NO_MONEY, $smallIntegerSingletonFactory->getAt_1(2), $basicColorFactory->WHITE, \org\allbinary\logic\java\bool\BooleanFactory::getInstance_0()->FALSE);
        $this->newUnitGameNotificationEvent = (new \org\allbinary\game\layer\hud\event\GameNotificationEvent())->jinit_GameNotificationEvent_5($this, \org\allbinary\game\layer\RTSGameStrings::getInstance_0()->NEW_UNIT, $smallIntegerSingletonFactory->getAt_1(2), $basicColorFactory->WHITE, \org\allbinary\logic\java\bool\BooleanFactory::getInstance_0()->FALSE);
        $this->getHashtable_0()->put_2(\org\allbinary\game\layer\waypoint\WorkWaypoint::$ID, $smallIntegerSingletonFactory->getAt_1(50));
        return $this;
    }
    public function setAllBinaryGameLayerManager_1($allBinaryGameLayerManager) {
        parent::setAllBinaryGameLayerManager_1($allBinaryGameLayerManager);
        $geographicMapCompositeInterface = $allBinaryGameLayerManager;
        $geographicMapInterface = $geographicMapCompositeInterface->getGeographicMapInterface_0()[0];
        $this->noMoneyGameNotificationEvent->setBasicColorP_1($geographicMapInterface->getForegroundBasicColor_0());
        $this->newUnitGameNotificationEvent->setBasicColorP_1($geographicMapInterface->getForegroundBasicColor_0());
    }
    public function processGameSpecific_5($associatedRtsLayer, $rtsPlayerLayerInterface, $layerManager, $item, $itemIndex) {
        parent::process_1($layerManager);
        $associatedRtsLayer2 = $associatedRtsLayer;
        $geographicMapCellPositionArea = $associatedRtsLayer2->geographicMapCellPositionAreaBase;
        $geographicMapCellPosition = $geographicMapCellPositionArea->getNextSurroundingGeographicMapCellPosition_0();
        $this->getHashtable_0()->put_2(\org\allbinary\layer\Layer::$ID, $associatedRtsLayer);
        $this->getHashtable_0()->put_2(self::$DECAL_ID, ($rtsPlayerLayerInterface)->getDecalBasicColor_0());
        if ((\JR::same($this->newUnconstructedRTSLayerInterfaceArray[$itemIndex], \org\allbinary\game\layer\special\CollidableDestroyableDamageableLayer::getNullInstance_0()))) {
            $this->newUnconstructedRTSLayerInterfaceArray[$itemIndex] = $this->getInstance_3($layerManager, $item, $geographicMapCellPosition);
        } else {
            $selectedCellPoint = $geographicMapCellPosition->getPoint_0();
            $positionedLayer = $this->newUnconstructedRTSLayerInterfaceArray[$itemIndex];
            $positionedLayer->setPosition_3($selectedCellPoint->getX_0(), $selectedCellPoint->getY_0(), $positionedLayer->getZP_0());
            $geographicMapCompositeInterface = $positionedLayer->allBinaryGameLayerManagerP;
            $geographicMapInterface = $geographicMapCompositeInterface->getGeographicMapInterface_0()[0];
            $positionedLayer->geographicMapCellPositionAreaBase->update_1($geographicMapInterface);
        }
        $cellPoint = $geographicMapCellPosition->getMidPoint_0();
        $rtsLayer = $this->newUnconstructedRTSLayerInterfaceArray[$itemIndex];
        $rtsLayer->setPosition_3(\JR::i32($cellPoint->getX_0() - $rtsLayer->getHalfWidth_0()), \JR::i32($cellPoint->getY_0() - $rtsLayer->getHalfHeight_0()), $rtsLayer->getZP_0());
        $this->attemptBuild_5($associatedRtsLayer2, $rtsPlayerLayerInterface, $layerManager, $rtsLayer, $itemIndex);
    }
    public function attemptBuild_5($associatedRtsLayer, $rtsPlayerLayerInterface, $layerManager, $layerInterface, $itemIndex) {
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
            $rtsPlayerLayerInterface->add_1(\org\allbinary\media\audio\BuildingSound::getInstance_0());
            $capital->removeMoney_1($cost);
            \org\allbinary\game\input\form\AssignWaypointsUtil::getInstance_0()->set_2($layerInterface, $associatedRtsLayer);
            $layerManager->appendAt_2($layerInterface, \org\allbinary\game\input\form\PlayersSingletonFactory::$total);
            $advancedRTSPlayerLayerInterface = $rtsPlayerLayerInterface;
            $advancedPlayerOwnedRTSLayers = $advancedRTSPlayerLayerInterface->getAdvancedPlayerOwnedRTSLayers_0();
            $advancedPlayerOwnedRTSLayers->addUnit_1($layerInterface);
            if ((!$rtsPlayerLayerInterface->implmentsArtificialIntelligenceCompositeInterface_0())) {
                \org\allbinary\game\layer\hud\event\GameNotificationEventHandler::getInstance_0()->fireEvent_1($this->newUnitGameNotificationEvent);
            }
        } else {
            $rtsPlayerLayerInterface->add_1(\org\allbinary\media\audio\ErrorSound::getInstance_0());
            if ((!$rtsPlayerLayerInterface->implmentsArtificialIntelligenceCompositeInterface_0())) {
                \org\allbinary\game\layer\hud\event\GameNotificationEventHandler::getInstance_0()->fireEvent_1($this->noMoneyGameNotificationEvent);
            }
        }
    }
}

\org\allbinary\game\input\form\UnitRTSFormInput::jclinit();

