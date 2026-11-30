<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input;

class SelectedRTSLayersPlayerGameInput extends \org\allbinary\game\input\PlayerGameInput {
    public $inputProcessorArray = null;
    public $list = null;
    public $isSingleKeyProcessing = false;
    public $selectedRTSLayersList = null;
    public $preSelectedRTSLayersList = null;
    public $paintSelectedRTSLayersList = null;
    public $rtsPlayerLayerInterface = null;
    public $selectRTSLayerVisitorInterface = null;
    public $upgradeGameNotificationEvent = null;
    public $noMoneyGameNotificationEvent = null;
    public $downgradeGameNotificationEvent = null;
    public static $jci_SelectedRTSLayersPlayerGameInput = false;

    public static function jclinit() {
        if (self::$jci_SelectedRTSLayersPlayerGameInput) {
            return;
        }
        self::$jci_SelectedRTSLayersPlayerGameInput = true;
    }

    public function initFields_SelectedRTSLayersPlayerGameInput() {
        $this->inputProcessorArray = \JR::newArray(\org\allbinary\game\input\InputFactory::getInstance_0()->MAX, null);
        $this->isSingleKeyProcessing = (\org\allbinary\game\configuration\feature\Features::getInstance_0()->isFeature_1(\org\allbinary\game\configuration\feature\InputFeatureFactory::getInstance_0()->SINGLE_KEY_REPEAT_PRESS) || \org\allbinary\game\configuration\feature\Features::getInstance_0()->isFeature_1(\org\allbinary\game\configuration\feature\InputFeatureFactory::getInstance_0()->SINGLE_KEY_PRESS));
        $this->selectedRTSLayersList = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $this->preSelectedRTSLayersList = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $this->paintSelectedRTSLayersList = \org\allbinary\util\BasicArrayListUtil::getInstance_0()->getImmutableInstance_0();
        return $this;
    }
    public function jinit_SelectedRTSLayersPlayerGameInput_5($towerInfoPaintable, $rtsPlayerLayerInterface, $list, $playerInputId, $selectRTSLayerVisitorFactoryInterface) {
        $this->jinit_PlayerGameInput_3($list, (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0(), $playerInputId);
        $this->initFields_SelectedRTSLayersPlayerGameInput();
        $this->initInputProcessors_0();
        $this->rtsPlayerLayerInterface = $rtsPlayerLayerInterface;
        $this->list = $list;
        $this->selectRTSLayerVisitorInterface = $selectRTSLayerVisitorFactoryInterface->create_1($this);
        $smallIntegerSingletonFactory = \org\allbinary\logic\math\SmallIntegerSingletonFactory::getInstance_0();
        $basicColorFactory = \org\allbinary\graphics\color\BasicColorFactory::getInstance_0();
        $this->upgradeGameNotificationEvent = (new \org\allbinary\game\layer\hud\event\GameNotificationEvent())->jinit_GameNotificationEvent_5($this, \org\allbinary\game\layer\RTSGameStrings::getInstance_0()->UPGRADE, $smallIntegerSingletonFactory->getAt_1(2), $basicColorFactory->PINK, \org\allbinary\logic\java\bool\BooleanFactory::getInstance_0()->FALSE);
        $this->noMoneyGameNotificationEvent = (new \org\allbinary\game\layer\hud\event\GameNotificationEvent())->jinit_GameNotificationEvent_5($this, \org\allbinary\game\layer\RTSGameStrings::getInstance_0()->NO_MONEY, $smallIntegerSingletonFactory->getAt_1(2), $basicColorFactory->PINK, \org\allbinary\logic\java\bool\BooleanFactory::getInstance_0()->FALSE);
        $this->downgradeGameNotificationEvent = (new \org\allbinary\game\layer\hud\event\GameNotificationEvent())->jinit_GameNotificationEvent_5($this, \org\allbinary\game\layer\RTSGameStrings::getInstance_0()->DOWNGRADE, $smallIntegerSingletonFactory->getAt_1(2), $basicColorFactory->PINK, \org\allbinary\logic\java\bool\BooleanFactory::getInstance_0()->FALSE);
        return $this;
    }
    public function setAllBinaryGameLayerManager_1($allBinaryGameLayerManager) {
        $geographicMapCompositeInterface = $allBinaryGameLayerManager;
        $geographicMapInterface = $geographicMapCompositeInterface->getGeographicMapInterface_0()[0];
        $this->upgradeGameNotificationEvent->setBasicColorP_1($geographicMapInterface->getForegroundBasicColor_0());
        $this->noMoneyGameNotificationEvent->setBasicColorP_1($geographicMapInterface->getForegroundBasicColor_0());
        $this->downgradeGameNotificationEvent->setBasicColorP_1($geographicMapInterface->getForegroundBasicColor_0());
    }
    public function isSelected_1($rtsLayer) {
        if ($this->selectedRTSLayersList->contains_1($rtsLayer)) {
            return true;
        } else {
            return false;
        }
    }
    public function upgrade_0() {
        $anyChanged = false;
        $index = \JR::i32($this->selectedRTSLayersList->size_0() - 1);
        for (; ($index >= 0); $index = \JR::i32($index - 1)) {
            $rtsLayer = $this->selectedRTSLayersList->get_1($index);
            if ($rtsLayer->isUpgradeable_0()) {
                $capital = $this->rtsPlayerLayerInterface->getCapital_0();
                $upgradeCost = $rtsLayer->getUpgradeCost_0();
                if (($upgradeCost <= $capital->getTotalMoney_0())) {
                    $anyChanged = true;
                    $this->rtsPlayerLayerInterface->add_1(\org\allbinary\media\audio\UpgradeSound::getInstance_0());
                    $rtsLayer->upgrade_0();
                    $capital->removeMoney_1($upgradeCost);
                    if ((!$this->rtsPlayerLayerInterface->implmentsArtificialIntelligenceCompositeInterface_0())) {
                        \org\allbinary\game\layer\hud\event\GameNotificationEventHandler::getInstance_0()->fireEvent_1($this->upgradeGameNotificationEvent);
                    }
                } else {
                    $this->rtsPlayerLayerInterface->add_1(\org\allbinary\media\audio\ErrorSound::getInstance_0());
                    if ((!$this->rtsPlayerLayerInterface->implmentsArtificialIntelligenceCompositeInterface_0())) {
                        \org\allbinary\game\layer\hud\event\GameNotificationEventHandler::getInstance_0()->fireEvent_1($this->noMoneyGameNotificationEvent);
                    }
                }
            }
        }
        if ($anyChanged) {
            $rtsPlayerGameInput = ($this->rtsPlayerLayerInterface->getPlayerGameInput_0());
            $rtsPlayerGameInput->updatePaintable_0();
        }
    }
    public function downgrade_0() {
        $anyChanged = false;
        $index = $this->selectedRTSLayersList->size_0();
        for (; (\JR::preInc($index, -1, 'INT') >= 0); ) {
            $rtsLayer = $this->selectedRTSLayersList->get_1($index);
            if ($rtsLayer->isDowngradeable_0()) {
                $anyChanged = true;
                $this->rtsPlayerLayerInterface->add_1(\org\allbinary\media\audio\DowngradeSound::getInstance_0());
                $downgradeCost = $rtsLayer->getDowngradeCost_0();
                $rtsLayer->downgrade_0();
                $capital = $this->rtsPlayerLayerInterface->getCapital_0();
                $capital->addMoney_1($downgradeCost);
                if ((!$this->rtsPlayerLayerInterface->implmentsArtificialIntelligenceCompositeInterface_0())) {
                    \org\allbinary\game\layer\hud\event\GameNotificationEventHandler::getInstance_0()->fireEvent_1($this->downgradeGameNotificationEvent);
                }
            }
        }
        if ($anyChanged) {
            $rtsPlayerGameInput = ($this->rtsPlayerLayerInterface->getPlayerGameInput_0());
            $rtsPlayerGameInput->updatePaintable_0();
        }
    }
    public function initInputProcessors_0() {
        $this->inputProcessorArray[\javax\microedition\lcdui\Canvas::$KEY_NUM1] = (new \org\allbinary\game\input\SelectedRTSLayersPlayerUpgradeGameInputProcessor())->jinit_SelectedRTSLayersPlayerUpgradeGameInputProcessor_1($this);
        $this->inputProcessorArray[\javax\microedition\lcdui\Canvas::$KEY_NUM3] = (new \org\allbinary\game\input\SelectedRTSLayersPlayerDowngradeGameInputProcessor())->jinit_SelectedRTSLayersPlayerDowngradeGameInputProcessor_1($this);
        \org\allbinary\game\input\GameInputProcessorUtil::init_1($this->inputProcessorArray);
    }
    public function processInputKey_1($key) {
        if (($this->selectedRTSLayersList !== null)) {
            $this->inputProcessorArray[$key]->processEvent_2(\org\allbinary\game\layer\AllBinaryGameLayerManager::getNullInstance_0(), \org\allbinary\game\input\event\GameKeyEvent::$NONE);
        }
    }
    public function processInput_1($layerManager) {
        try {
            $size = $this->list->size_0();
            $key = 0;
            $index = 0;
            for (; ($index < $size); $index = \JR::i32($index + 1)) {
                $gameKeyEvent = $this->list->get_1($index);
                $key = $gameKeyEvent->getKey_0();
                $this->processInputKey_1($key);
            }
            if ($this->isSingleKeyProcessing) {
                $this->clear_0();
            } else {
                $this->update_0();
            }
        } catch (\Throwable $jxN92529) {
            $jcN92529 = \JR::caught($jxN92529);
            if (($jcN92529 instanceof \java\lang\Exception)) {
                $e = $jcN92529;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->gameInputStrings->PROCESS_INPUT, $e);
            } else {
                throw $jxN92529;
            }
        }
    }
    public function getSelectedBasicArrayList_0() {
        return $this->selectedRTSLayersList;
    }
    public function addSelectedRTSLayer_1($selectedLayer) {
        $this->paintSelectedRTSLayersList = \org\allbinary\util\BasicArrayListUtil::getInstance_0()->getImmutableInstance_0();
        if ((\JR::same($selectedLayer, \org\allbinary\game\layer\special\CollidableDestroyableDamageableLayer::getNullInstance_0()))) {
            $this->deselectAll_0();
            $this->selectedRTSLayersList->clear_0();
        } else {
            if ((!$this->selectedRTSLayersList->contains_1($selectedLayer))) {
                $this->selectedRTSLayersList->add_1($selectedLayer);
            }
        }
        $this->paintSelectedRTSLayersList = $this->selectedRTSLayersList;
    }
    public function setSelectedRTSLayer_1($selectedLayer) {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1('Selected Layer: ');
        if (($selectedLayer !== null)) {
            $stringBuffer->append_1($selectedLayer->getName_0());
        }
        $this->logUtil->putF_3($stringBuffer->toString_0(), $this, 'setSelectedRTSLayer');
        $this->paintSelectedRTSLayersList = \org\allbinary\util\BasicArrayListUtil::getInstance_0()->getImmutableInstance_0();
        $this->selectRTSLayerVisitorInterface->visit_1($selectedLayer);
        $this->deselectAll_0();
        if (($this->selectedRTSLayersList->size_0() > 0)) {
            $this->getPreSelectedRTSLayersList_0()->clear_0();
            $tempList = $this->getPreSelectedRTSLayersList_0();
            $this->preSelectedRTSLayersList = $this->selectedRTSLayersList;
            $this->selectedRTSLayersList = $tempList;
            $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('Preselected: ')->append_1($this->preSelectedRTSLayersList->toString_0())->toString_0(), $this, 'setSelectedRTSLayer');
        }
        if ((!\JR::same($selectedLayer, \org\allbinary\game\layer\special\CollidableDestroyableDamageableLayer::getNullInstance_0()))) {
            $this->selectedRTSLayersList->add_1($selectedLayer);
        }
        $this->paintSelectedRTSLayersList = $this->selectedRTSLayersList;
    }
    public function getLastSelectedRtsLayer_0() {
        if ($this->isAnyRTSLayerSelected_0()) {
            return $this->selectedRTSLayersList->get_1(\JR::i32($this->selectedRTSLayersList->size_0() - 1));
        } else {
            return \org\allbinary\game\layer\special\CollidableDestroyableDamageableLayer::getNullInstance_0();
        }
    }
    public function selectAllPreselected_0() {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1('Select all Preselected: ');
        $stringBuffer->append_1($this->preSelectedRTSLayersList->toString_0());
        $this->logUtil->putF_3($stringBuffer->toString_0(), $this, 'selectAllPreselected');
        $index = \JR::i32($this->preSelectedRTSLayersList->size_0() - 1);
        for (; ($index >= 0); $index = \JR::i32($index - 1)) {
            $rtsLayer = $this->preSelectedRTSLayersList->get_1($index);
            $rtsLayer->select_0();
        }
    }
    public function deselectAllPreselected_0() {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1('Deselect all Preselected: ');
        $stringBuffer->append_1($this->preSelectedRTSLayersList->toString_0());
        $this->logUtil->putF_3($stringBuffer->toString_0(), $this, 'deselectAllPreselected');
        $index = \JR::i32($this->preSelectedRTSLayersList->size_0() - 1);
        for (; ($index >= 0); $index = \JR::i32($index - 1)) {
            $rtsLayer = $this->preSelectedRTSLayersList->get_1($index);
            $rtsLayer->deselect_0();
        }
        $this->preSelectedRTSLayersList->clear_0();
    }
    public function deselectAll_0() {
        $index = \JR::i32($this->selectedRTSLayersList->size_0() - 1);
        for (; ($index >= 0); $index = \JR::i32($index - 1)) {
            $rtsLayer = $this->selectedRTSLayersList->get_1($index);
            $rtsLayer->deselect_0();
        }
    }
    public function isAnyRTSLayerSelected_0() {
        if (($this->selectedRTSLayersList->size_0() == 0)) {
            return false;
        }
        return true;
    }
    public function getPaintSelectedRTSLayersList_0() {
        return $this->paintSelectedRTSLayersList;
    }
    public function getPreSelectedRTSLayersList_0() {
        return $this->preSelectedRTSLayersList;
    }
}

\org\allbinary\game\input\SelectedRTSLayersPlayerGameInput::jclinit();

