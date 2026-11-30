<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input\form;

class TechRTSFormInput extends \org\allbinary\game\input\form\RTSFormInput {
    public $EVENT = null;
    public $noMoneyGameNotificationEvent = null;
    public static $jci_TechRTSFormInput = false;

    public static function jclinit() {
        if (self::$jci_TechRTSFormInput) {
            return;
        }
        self::$jci_TechRTSFormInput = true;
    }

    public function initFields_TechRTSFormInput() {
        $this->EVENT = (new \org\allbinary\logic\util\event\AllBinaryEventObject())->jinit_AllBinaryEventObject_1($this);
        return $this;
    }
    public function jinit_TechRTSFormInput_1($groupInterface) {
        $this->jinit_RTSFormInput_1($groupInterface);
        $this->initFields_TechRTSFormInput();
        $basicColorFactory = \org\allbinary\graphics\color\BasicColorFactory::getInstance_0();
        $this->noMoneyGameNotificationEvent = (new \org\allbinary\game\layer\hud\event\GameNotificationEvent())->jinit_GameNotificationEvent_5($this, \org\allbinary\game\layer\RTSGameStrings::getInstance_0()->NO_MONEY, \org\allbinary\logic\math\SmallIntegerSingletonFactory::getInstance_0()->getAt_1(2), $basicColorFactory->WHITE, \org\allbinary\logic\java\bool\BooleanFactory::getInstance_0()->FALSE);
        return $this;
    }
    public function setAllBinaryGameLayerManager_1($allBinaryGameLayerManager) {
        parent::setAllBinaryGameLayerManager_1($allBinaryGameLayerManager);
        $geographicMapCompositeInterface = $allBinaryGameLayerManager;
        $geographicMapInterface = $geographicMapCompositeInterface->getGeographicMapInterface_0()[0];
        $this->noMoneyGameNotificationEvent->setBasicColorP_1($geographicMapInterface->getForegroundBasicColor_0());
    }
    public function processGameSpecific_5($associatedRtsLayer, $rtsPlayerLayerInterface, $layerManager, $item, $itemIndex) {
        parent::process_1($layerManager);
        $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $stringMaker = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $technologyRTSInterfaceImageItem = $item;
        $rtsInterface = $technologyRTSInterfaceImageItem->getRtsInterface_0();
        $this->logUtil->putF_3($stringMaker->append_1('isUpgradeable: ')->appendboolean_1($rtsInterface->isUpgradeable_0())->toString_0(), $this, $commonStrings->PROCESS);
        if ($rtsInterface->isUpgradeable_0()) {
            $cost = $rtsInterface->getUpgradeCost_0();
            $capital = $rtsPlayerLayerInterface->getCapital_0();
            $stringMaker->delete_2(0, $stringMaker->length_0());
            $this->logUtil->putF_3($stringMaker->appendint_1($cost)->append_1('<=')->appendint_1($capital->getTotalMoney_0())->toString_0(), $this, $commonStrings->PROCESS);
            if (($cost <= $capital->getTotalMoney_0())) {
                $rtsPlayerLayerInterface->add_1(\org\allbinary\media\audio\BuildingSound::getInstance_0());
                $capital->removeMoney_1($cost);
                $rtsInterface->upgrade_0();
                $technologyRTSInterfaceImageItem->update_0();
                \org\allbinary\game\rts\technology\event\TechEventHandler::getInstance_0()->fireEvent_1($this->EVENT);
            } else {
                $rtsPlayerLayerInterface->add_1(\org\allbinary\media\audio\ErrorSound::getInstance_0());
                if ((!$rtsPlayerLayerInterface->implmentsArtificialIntelligenceCompositeInterface_0())) {
                    \org\allbinary\game\layer\hud\event\GameNotificationEventHandler::getInstance_0()->fireEvent_1($this->noMoneyGameNotificationEvent);
                }
            }
        }
    }
}

\org\allbinary\game\input\form\TechRTSFormInput::jclinit();

