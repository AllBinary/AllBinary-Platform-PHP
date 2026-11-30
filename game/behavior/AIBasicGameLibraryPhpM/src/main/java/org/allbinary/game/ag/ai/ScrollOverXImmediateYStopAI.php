<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\ag\ai;

class ScrollOverXImmediateYStopAI extends \org\allbinary\game\ai\BasicAI {
    public static $jci_ScrollOverXImmediateYStopAI = false;

    public static function jclinit() {
        if (self::$jci_ScrollOverXImmediateYStopAI) {
            return;
        }
        self::$jci_ScrollOverXImmediateYStopAI = true;
    }

    public function initFields_ScrollOverXImmediateYStopAI() {
        return $this;
    }
    public function jinit_ScrollOverXImmediateYStopAI_2($ownerLayerInterface, $gameInput) {
        $this->jinit_BasicAI_2($ownerLayerInterface, $gameInput);
        $this->initFields_ScrollOverXImmediateYStopAI();
        return $this;
    }
    public function processAI_1($allBinaryLayerManager) {
        $ownerLayerInterface = $this->getOwnerLayerInterface_0();
        $x = $ownerLayerInterface->getXP_0();
        $y = $ownerLayerInterface->getYP_0();
        $x2 = $ownerLayerInterface->getX2_0();
        $y2 = $ownerLayerInterface->getY2_0();
        $width = $ownerLayerInterface->getWidth_0();
        $height = $ownerLayerInterface->getHeight_0();
        $displayInfo = \org\allbinary\graphics\displayable\DisplayInfoSingleton::getInstance_0();
        if (($x2 > $displayInfo->getLastWidth_0())) {
            $ownerLayerInterface->setPosition_3(0, $y, $ownerLayerInterface->getZP_0());
        }
        if (($y2 > $displayInfo->getLastHeight_0())) {
            $ownerLayerInterface->setPosition_3($x, \JR::i32($displayInfo->getLastHeight_0() - $height), $ownerLayerInterface->getZP_0());
        }
        if (($x < 0)) {
            $ownerLayerInterface->setPosition_3(\JR::i32($displayInfo->getLastWidth_0() - $width), $y, $ownerLayerInterface->getZP_0());
        }
        if (($y < 0)) {
            $ownerLayerInterface->setPosition_3($x, 0, $ownerLayerInterface->getZP_0());
        }
    }
}

\org\allbinary\game\ag\ai\ScrollOverXImmediateYStopAI::jclinit();

