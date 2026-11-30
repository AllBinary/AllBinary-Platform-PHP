<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input;

class HumanRTSPlayerGameInput extends \org\allbinary\game\input\RTSPlayerGameInput implements \org\allbinary\input\motion\gesture\observer\BaseMotionGestureEventListener {
    public $isDragging = false;
    public $gameStateFactory = null;
    public $rectangleCollisionUtil = null;
    public $touchMotionGestureFactory = null;
    public $PRESSED = null;
    public $RELEASED = null;
    public $touchButtonsBuilderFactory = null;
    public $notYoursGameNotificationEvent = null;
    public $selectedRtsLayer = null;
    public $startPoint = null;
    public $endPoint = null;
    public $POSSIBLE = null;
    public $AT = null;
    public $METHOD = null;
    public $ADDING = null;
    public $SPACE = null;
    public $multiSelectPaintable = null;
    public static $jci_HumanRTSPlayerGameInput = false;

    public static function jclinit() {
        if (self::$jci_HumanRTSPlayerGameInput) {
            return;
        }
        self::$jci_HumanRTSPlayerGameInput = true;
    }

    public function initFields_HumanRTSPlayerGameInput() {
        $this->isDragging = false;
        $this->gameStateFactory = \org\allbinary\game\state\GameStateFactory::getInstance_0();
        $this->rectangleCollisionUtil = \org\allbinary\math\RectangleCollisionUtil::getInstance_0();
        $this->touchMotionGestureFactory = \org\allbinary\input\motion\gesture\TouchMotionGestureFactory::getInstance_0();
        $this->PRESSED = $this->touchMotionGestureFactory->PRESSED;
        $this->RELEASED = $this->touchMotionGestureFactory->RELEASED;
        $this->selectedRtsLayer = \org\allbinary\game\layer\special\CollidableDestroyableDamageableLayer::getNullInstance_0();
        $this->startPoint = \org\allbinary\graphics\PointFactory::getInstance_0()->ZERO_ZERO;
        $this->endPoint = \org\allbinary\graphics\PointFactory::getInstance_0()->ZERO_ZERO;
        $this->POSSIBLE = 'Possible: ';
        $this->AT = 'At: ';
        $this->METHOD = 'makeSelection';
        $this->ADDING = 'Adding: ';
        $this->SPACE = \org\allbinary\string\CommonSeps::getInstance_0()->SPACE;
        $this->multiSelectPaintable = (new \org\allbinary\game\layer\MultiSelectPaintable())->jinit_MultiSelectPaintable_0();
        return $this;
    }
    public function jinit_HumanRTSPlayerGameInput_8($gameCanvas, $inputList, $playerInputId, $towerInfoPaintable, $rtsPlayerLayerInterface, $layerPositionFinderInterface, $selectRTSLayerVisitorFactoryInterface, $touchButtonsBuilderFactory) {
        $this->jinit_RTSPlayerGameInput_7($gameCanvas, $inputList, $playerInputId, $towerInfoPaintable, $rtsPlayerLayerInterface, $layerPositionFinderInterface, $selectRTSLayerVisitorFactoryInterface);
        $this->initFields_HumanRTSPlayerGameInput();
        $this->touchButtonsBuilderFactory = $touchButtonsBuilderFactory;
        $basicColorFactory = \org\allbinary\graphics\color\BasicColorFactory::getInstance_0();
        $this->notYoursGameNotificationEvent = (new \org\allbinary\game\layer\hud\event\GameNotificationEvent())->jinit_GameNotificationEvent_5($this, \org\allbinary\game\layer\RTSGameStrings::getInstance_0()->NOT_YOURS, \org\allbinary\logic\math\SmallIntegerSingletonFactory::getInstance_0()->getAt_1(2), $basicColorFactory->PINK, \org\allbinary\logic\java\bool\BooleanFactory::getInstance_0()->FALSE);
        \org\allbinary\input\motion\gesture\observer\BasicMotionGesturesHandler::getInstance_0()->addListenerInterface_1($this);
        return $this;
    }
    public function setAllBinaryGameLayerManager_1($allBinaryGameLayerManager) {
        $geographicMapCompositeInterface = $allBinaryGameLayerManager;
        $geographicMapInterface = $geographicMapCompositeInterface->getGeographicMapInterface_0()[0];
        $this->notYoursGameNotificationEvent->setBasicColorP_1($geographicMapInterface->getForegroundBasicColor_0());
    }
    public function processDraggingMotionInput_1($layerManager) {
        $motionGestureEvent = $this->getMotionGestureInputList_0()->get_1(\JR::i32($this->getMotionGestureInputList_0()->size_0() - 1));
        $motionGestureInput = $motionGestureEvent->getMotionGesture_0();
        $rtsFormInput = $this->getSelectedRtsFormInput_0();
        if (($motionGestureInput === $this->PRESSED)) {
            $point = $motionGestureEvent->getCurrentPoint_0();
            if ($this->getRtsPlayerLayerInterface_0()->getCurrentScrollSelectionForm_0()->isInForm_1($point)) {
                $this->isDragging = $rtsFormInput->processSticky_4($this->getSelectedRtsLayer_0(), $this->getRtsPlayerLayerInterface_0(), $layerManager, $point);
            }
        } else if (($motionGestureInput === $this->RELEASED)) {
            $point = $motionGestureEvent->getCurrentPoint_0();
            if ($this->getRtsPlayerLayerInterface_0()->getCurrentScrollSelectionForm_0()->isInForm_1($point)) {
                $rtsFormInput->processAtPoint_4($this->getSelectedRtsLayer_0(), $this->getRtsPlayerLayerInterface_0(), $layerManager, $point);
            } else if ($rtsFormInput->isStickyItemSelected_0()) {
                $previousRtsFormInput = $rtsFormInput;
                $this->select_1($motionGestureEvent);
                $this->getSelectedBuildingPlayerGameInput_0()->selectAllPreselected_0();
                $previousRtsFormInput->processAtPoint_4($this->getSelectedRtsLayer_0(), $this->getRtsPlayerLayerInterface_0(), $layerManager, $point);
                $this->getSelectedBuildingPlayerGameInput_0()->deselectAllPreselected_0();
            } else {
                $this->select_1($motionGestureEvent);
            }
            $rtsFormInput->setStickyItemSelected_1(false);
            $rtsFormInput->setSelectedStickyItem_1(\org\allbinary\graphics\form\item\ABCustomItem::getNullInstance_0());
            $rtsFormInput->setSelectedStickyItemIndex_1(-1);
            return true;
        }
        return false;
    }
    public function makeSelection_0() {
        $rtsLayerList = $this->getRtsPlayerLayerInterface_0()->getPlayerOwnedRTSLayers_0()->rtsLayerList;
        $rectX1 = $this->startPoint->getX_0();
        $rectY1 = $this->startPoint->getY_0();
        $rectX2 = $this->endPoint->getX_0();
        $rectY2 = $this->endPoint->getY_0();
        if (($rectX1 > $rectX2)) {
            $rectX2 = $rectX1;
            $rectX1 = $this->endPoint->getX_0();
        }
        if (($rectY1 > $rectY2)) {
            $rectY2 = $rectY1;
            $rectY1 = $this->endPoint->getY_0();
        }
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($this->AT);
        $stringBuffer->appendint_1($rectX1);
        $stringBuffer->append_1($this->SPACE);
        $stringBuffer->appendint_1($rectY1);
        $stringBuffer->append_1($this->SPACE);
        $stringBuffer->appendint_1($rectX2);
        $stringBuffer->append_1($this->SPACE);
        $stringBuffer->appendint_1($rectY2);
        $this->logUtil->putF_3($stringBuffer->toString_0(), $this, $this->METHOD);
        $rtsLayer = null;
        $index = \JR::i32($rtsLayerList->size_0() - 1);
        for (; ($index >= 0); $index = \JR::i32($index - 1)) {
            $rtsLayer = $rtsLayerList->get_1($index);
            $stringBuffer->delete_2(0, $stringBuffer->length_0());
            $viewPosition = $rtsLayer->getViewPosition_0();
            $stringBuffer->append_1($this->POSSIBLE);
            $stringBuffer->append_1($rtsLayer->getName_0());
            $stringBuffer->append_1($this->SPACE);
            $stringBuffer->append_1($this->AT);
            $stringBuffer->appendint_1((\JR::i32($viewPosition->getX_0() + $rtsLayer->getHalfWidth_0())));
            $stringBuffer->append_1($this->SPACE);
            $stringBuffer->appendint_1((\JR::i32($viewPosition->getY_0() + $rtsLayer->getHalfHeight_0())));
            $this->logUtil->putF_3($stringBuffer->toString_0(), $this, $this->METHOD);
            if ($this->rectangleCollisionUtil->isInside_6($rectX1, $rectY1, $rectX2, $rectY2, \JR::i32($viewPosition->getX_0() + $rtsLayer->getHalfWidth_0()), \JR::i32($viewPosition->getY_0() + $rtsLayer->getHalfHeight_0()))) {
                $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($this->ADDING)->append_1($rtsLayer->getName_0())->toString_0(), $this, $this->METHOD);
                $rtsLayer->select_0();
                $this->getSelectedBuildingPlayerGameInput_0()->addSelectedRTSLayer_1($rtsLayer);
            }
        }
        $gameLayer = $this->getSelectedBuildingPlayerGameInput_0()->getLastSelectedRtsLayer_0();
        if ((!\JR::same($gameLayer, \org\allbinary\game\layer\special\CollidableDestroyableDamageableLayer::getNullInstance_0()))) {
            $lastRTSLayer = $gameLayer;
            if ((!\JR::same($lastRTSLayer->getScrollSelectionForm_0(), \org\allbinary\graphics\form\ScrollSelectionForm::getNullScrollSelectionForm_0()))) {
                $this->updateForm_2($lastRTSLayer->getScrollSelectionForm_0(), $lastRTSLayer->getRTSFormInput_0());
                $this->setSelectedRtsLayer_1($lastRTSLayer);
            }
        }
        $this->updatePaintable_0();
    }
    public function processSelectionBoxMotionInput_1($layerManager) {
        $index = \JR::i32($this->getMotionGestureInputList_0()->size_0() - 1);
        for (; ($index >= 0); $index = \JR::i32($index - 1)) {
            $motionGestureEvent = $this->getMotionGestureInputList_0()->get_1($index);
            $motionGestureInput = $motionGestureEvent->getMotionGesture_0();
            $point = $motionGestureEvent->getCurrentPoint_0();
            if ((\JR::same($motionGestureInput, $this->touchMotionGestureFactory->PRESSED))) {
                $this->startPoint = $point;
                $this->endPoint = $point;
            } else if ((\JR::same($motionGestureInput, $this->touchMotionGestureFactory->RELEASED))) {
                $this->endPoint = $point;
                $this->makeSelection_0();
                $this->startPoint = \org\allbinary\graphics\PointFactory::getInstance_0()->ZERO_ZERO;
                $this->endPoint = \org\allbinary\graphics\PointFactory::getInstance_0()->ZERO_ZERO;
            } else {
                $this->endPoint = $point;
            }
        }
    }
    public function processMotionInput_1($layerManager) {
        if (($this->getMotionGestureInputList_0()->size_0() > 0)) {
            $endDrag = $this->processDraggingMotionInput_1($layerManager);
            if ((!$this->isDragging)) {
                $this->processSelectionBoxMotionInput_1($layerManager);
            }
            if ($endDrag) {
                $this->isDragging = false;
            }
        }
        $this->getMotionGestureInputList_0()->clear_0();
    }
    public function setSelectedRtsFormInput_1($selectedRtsFormInput) {
        $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1(\org\allbinary\string\CommonLabels::getInstance_0()->START)->append_1(\org\allbinary\logic\string\StringUtil::getInstance_0()->toString_1($selectedRtsFormInput))->toString_0(), $this, 'setSelectedRtsFormInput');
        parent::setSelectedRtsFormInput_1($selectedRtsFormInput);
        $this->setSelectedRtsLayer_1(\org\allbinary\game\layer\special\CollidableDestroyableDamageableLayer::getNullInstance_0());
    }
    public function updateFormForLayer_1($rtsLayer) {
        $scrollSelectionForm = $rtsLayer->getScrollSelectionForm_0();
        if (((!\JR::same($scrollSelectionForm, \org\allbinary\graphics\form\ScrollSelectionForm::getNullScrollSelectionForm_0())) && (\JR::same($this->getRtsPlayerLayerInterface_0()->getGroupInterface_0()[0], $rtsLayer->getGroupInterface_0()[0])))) {
            $this->updateForm_2($scrollSelectionForm, $rtsLayer->getRTSFormInput_0());
            $this->getSelectedBuildingPlayerGameInput_0()->setSelectedRTSLayer_1(\org\allbinary\game\layer\special\CollidableDestroyableDamageableLayer::getNullInstance_0());
            $this->setSelectedRtsLayer_1($rtsLayer);
        } else {
            $this->getRtsPlayerLayerInterface_0()->setCurrentScrollSelectionForm_1($this->getRtsPlayerLayerInterface_0()->getBuildingScrollSelectionForm_0());
            $this->setSelectedRtsFormInput_1($this->getRtsPlayerLayerInterface_0()->getRTSFormInput_0());
            $this->getSelectedBuildingPlayerGameInput_0()->setSelectedRTSLayer_1(\org\allbinary\game\layer\special\CollidableDestroyableDamageableLayer::getNullInstance_0());
        }
    }
    public function updateForm_2($scrollSelectionForm, $rtfFormInput) {
        $this->getRtsPlayerLayerInterface_0()->setCurrentScrollSelectionForm_1($scrollSelectionForm);
        $this->setSelectedRtsFormInput_1($rtfFormInput);
    }
    public function setSelectedRTSLayer_2($rtSLayer, $geographicMapCellPosition) {
        if (((!\JR::same($rtSLayer, \org\allbinary\game\layer\special\CollidableDestroyableDamageableLayer::getNullInstance_0())) && (!\JR::same($this->getRtsPlayerLayerInterface_0()->getGroupInterface_0()[0], $rtSLayer->getGroupInterface_0()[0])))) {
            $this->getRtsPlayerLayerInterface_0()->add_1(\org\allbinary\media\audio\ErrorSound::getInstance_0());
            \org\allbinary\game\layer\hud\event\GameNotificationEventHandler::getInstance_0()->fireEvent_1($this->notYoursGameNotificationEvent);
            return;
        }
        $gameCanvas = $this->getGameCanvas_0();
        if ((!\JR::same($rtSLayer, \org\allbinary\game\layer\special\CollidableDestroyableDamageableLayer::getNullInstance_0()))) {
            $this->getRtsPlayerLayerInterface_0()->add_1(\org\allbinary\media\audio\SelectBuildingSound::getInstance_0());
            $rtsLayer = $rtSLayer;
            $rtsLayer->select_0();
            $this->updateFormForLayer_1($rtsLayer);
            if ((\JR::same($gameCanvas->getGameState_0(), $this->gameStateFactory->PLAYING_GAME_STATE))) {
                if ($rtsLayer->isSelfUpgradeable_0()) {
                    $gameCanvas->updateCurrentTouchInputFactory_1((new \org\allbinary\input\motion\button\RTSTouchButtonsBuilder())->jinit_RTSTouchButtonsBuilder_0());
                } else {
                    $gameCanvas->updateCurrentTouchInputFactory_1((new \org\allbinary\input\motion\button\NoBuildingSelectedTouchButtonsBuilder())->jinit_NoBuildingSelectedTouchButtonsBuilder_0());
                }
            } else {
                $endLevelTouchButtonsBuilder = (new \org\allbinary\input\motion\button\EndLevelTouchButtonsBuilder())->jinit_EndLevelTouchButtonsBuilder_0();
                if (($this->touchButtonsBuilderFactory !== null)) {
                    $endLevelTouchButtonsBuilder->add_1($this->touchButtonsBuilderFactory->getInstance_0());
                }
                $gameCanvas->updateCurrentTouchInputFactory_1($endLevelTouchButtonsBuilder);
            }
        } else {
            $this->logUtil->putF_3('Set Player Default Form', $this, 'setSelectedRTSLayer');
            $this->getRtsPlayerLayerInterface_0()->setCurrentScrollSelectionForm_1($this->getRtsPlayerLayerInterface_0()->getBuildingScrollSelectionForm_0());
            $this->setSelectedRtsFormInput_1($this->getRtsPlayerLayerInterface_0()->getRTSFormInput_0());
            $this->getSelectedBuildingPlayerGameInput_0()->setSelectedRTSLayer_1(\org\allbinary\game\layer\special\CollidableDestroyableDamageableLayer::getNullInstance_0());
            if ((\JR::same($gameCanvas->getGameState_0(), $this->gameStateFactory->PLAYING_GAME_STATE))) {
                $gameCanvas->updateCurrentTouchInputFactory_1((new \org\allbinary\input\motion\button\NoBuildingSelectedTouchButtonsBuilder())->jinit_NoBuildingSelectedTouchButtonsBuilder_0());
            } else {
                $endLevelNoBuildingSelectedTouchButtonsBuilder = (new \org\allbinary\input\motion\button\EndLevelNoBuildingSelectedTouchButtonsBuilder())->jinit_EndLevelNoBuildingSelectedTouchButtonsBuilder_0();
                if (($this->touchButtonsBuilderFactory !== null)) {
                    $endLevelNoBuildingSelectedTouchButtonsBuilder->add_1($this->touchButtonsBuilderFactory->getInstance_0());
                }
                $gameCanvas->updateCurrentTouchInputFactory_1($endLevelNoBuildingSelectedTouchButtonsBuilder);
            }
        }
        $this->getSelectedRtsFormInput_0()->setSelectedGeographicCellPosition_1($geographicMapCellPosition);
        $this->getSelectedBuildingPlayerGameInput_0()->setSelectedRTSLayer_1($rtSLayer);
        $this->updatePaintable_0();
    }
    public function updatePaintable_0() {
        $list = $this->getSelectedBuildingPlayerGameInput_0()->getSelectedBasicArrayList_0();
        if (($list->size_0() > 1)) {
            $geographicMapCompositeInterface = $this->getGameCanvas_0();
            $geographicMapInterface = $geographicMapCompositeInterface->getGeographicMapInterface_0()[0];
            $this->multiSelectPaintable->setBasicColorP_1($geographicMapInterface->getForegroundBasicColor_0());
            $this->multiSelectPaintable->update_1($list);
            $this->getRTSLayerInfoPaintable_0()->updateRTSLayerInfoSelection_1($this->multiSelectPaintable);
        } else if (($list->size_0() == 1)) {
            $rtsLayer = $list->get_1(0);
            $this->getRTSLayerInfoPaintable_0()->updateRTSLayerInfoSelection_1($rtsLayer->createHudPaintable_0());
        } else {
            $this->getRTSLayerInfoPaintable_0()->updateRTSLayerInfoInit_1(\org\allbinary\graphics\paint\NullInitUpdatePaintable::getInstance_0());
        }
    }
    public function paint_1($graphics) {
        parent::paint_1($graphics);
        if (((!\JR::same($this->startPoint, \org\allbinary\graphics\PointFactory::getInstance_0()->ZERO_ZERO)) && (!\JR::same($this->endPoint, \org\allbinary\graphics\PointFactory::getInstance_0()->ZERO_ZERO)))) {
            $graphics->setColor_1(\JV::intValue_0(\org\allbinary\graphics\color\BasicColorFactory::getInstance_0()->RED));
            $rectX1 = $this->startPoint->getX_0();
            $rectY1 = $this->startPoint->getY_0();
            $rectX2 = $this->endPoint->getX_0();
            $rectY2 = $this->endPoint->getY_0();
            if (($rectX1 > $rectX2)) {
                $rectX2 = $rectX1;
                $rectX1 = $this->endPoint->getX_0();
            }
            if (($rectY1 > $rectY2)) {
                $rectY2 = $rectY1;
                $rectY1 = $this->endPoint->getY_0();
            }
            $graphics->drawRect_4($rectX1, $rectY1, \JR::i32($rectX2 - $rectX1), \JR::i32($rectY2 - $rectY1));
        }
    }
    public function onMotionGestureEvent_1($motionGestureEvent) {
        $this->getMotionGestureInputList_0()->add_1($motionGestureEvent);
    }
    public function onScrolledMotionGestureEvent_1($motionGestureEvent) {
    }
    public function getSelectedRtsLayer_0() {
        return $this->selectedRtsLayer;
    }
    public function setSelectedRtsLayer_1($selectedRtsLayer) {
        $this->selectedRtsLayer = $selectedRtsLayer;
    }
}

\org\allbinary\game\input\HumanRTSPlayerGameInput::jclinit();

