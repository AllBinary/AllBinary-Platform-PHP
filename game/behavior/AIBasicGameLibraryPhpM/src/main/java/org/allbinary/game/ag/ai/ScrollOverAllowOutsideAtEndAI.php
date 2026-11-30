<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\ag\ai;

class ScrollOverAllowOutsideAtEndAI extends \org\allbinary\game\ai\BasicAI {
    public static $jci_ScrollOverAllowOutsideAtEndAI = false;

    public static function jclinit() {
        if (self::$jci_ScrollOverAllowOutsideAtEndAI) {
            return;
        }
        self::$jci_ScrollOverAllowOutsideAtEndAI = true;
    }

    public function initFields_ScrollOverAllowOutsideAtEndAI() {
        return $this;
    }
    public function jinit_ScrollOverAllowOutsideAtEndAI_2($ownerLayerInterface, $gameInput) {
        $this->jinit_BasicAI_2($ownerLayerInterface, $gameInput);
        $this->initFields_ScrollOverAllowOutsideAtEndAI();
        return $this;
    }
    public function processAI_1($allBinaryLayerManager) {
        $ownerLayerInterface = $this->getOwnerLayerInterface_0();
        $x = $ownerLayerInterface->getXP_0();
        $y = $ownerLayerInterface->getYP_0();
        $width = $ownerLayerInterface->getWidth_0();
        $height = $ownerLayerInterface->getHeight_0();
        $displayInfo = \org\allbinary\graphics\displayable\DisplayInfoSingleton::getInstance_0();
        if (($x > $displayInfo->getLastWidth_0())) {
            $ownerLayerInterface->setPosition_3(\JR::i32(-$width), $y, $ownerLayerInterface->getZP_0());
        }
        if (($y > $displayInfo->getLastHeight_0())) {
            $ownerLayerInterface->setPosition_3($x, \JR::i32(-$height), $ownerLayerInterface->getZP_0());
        }
        if (($x < \JR::i32(-$width))) {
            $ownerLayerInterface->setPosition_3(\JR::i32($displayInfo->getLastWidth_0() + $width), $y, $ownerLayerInterface->getZP_0());
        }
        if (($y < \JR::i32(-$height))) {
            $ownerLayerInterface->setPosition_3($x, \JR::i32($displayInfo->getLastHeight_0() + $height), $ownerLayerInterface->getZP_0());
        }
    }
}

\org\allbinary\game\ag\ai\ScrollOverAllowOutsideAtEndAI::jclinit();

