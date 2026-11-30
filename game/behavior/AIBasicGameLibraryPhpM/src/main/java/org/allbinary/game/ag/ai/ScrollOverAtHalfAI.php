<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\ag\ai;

class ScrollOverAtHalfAI extends \org\allbinary\game\ai\BasicAI {
    public static $jci_ScrollOverAtHalfAI = false;

    public static function jclinit() {
        if (self::$jci_ScrollOverAtHalfAI) {
            return;
        }
        self::$jci_ScrollOverAtHalfAI = true;
    }

    public function initFields_ScrollOverAtHalfAI() {
        return $this;
    }
    public function jinit_ScrollOverAtHalfAI_2($ownerLayerInterface, $gameInput) {
        $this->jinit_BasicAI_2($ownerLayerInterface, $gameInput);
        $this->initFields_ScrollOverAtHalfAI();
        return $this;
    }
    public function processAI_1($allBinaryLayerManager) {
        $ownerLayerInterface = $this->getOwnerLayerInterface_0();
        $x = $ownerLayerInterface->getXP_0();
        $y = $ownerLayerInterface->getYP_0();
        $halfWidth = $ownerLayerInterface->getHalfWidth_0();
        $halfHeight = $ownerLayerInterface->getHalfHeight_0();
        $displayInfo = \org\allbinary\graphics\displayable\DisplayInfoSingleton::getInstance_0();
        if (($x > \JR::i32($displayInfo->getLastWidth_0() - $halfWidth))) {
            $ownerLayerInterface->setPosition_3(\JR::i32($halfWidth + 1), $y, $ownerLayerInterface->getZP_0());
        }
        if (($y > \JR::i32($displayInfo->getLastHeight_0() - $halfHeight))) {
            $ownerLayerInterface->setPosition_3($x, \JR::i32($halfHeight + 1), $ownerLayerInterface->getZP_0());
        }
        if (($x < \JR::i32(-$halfWidth))) {
            $ownerLayerInterface->setPosition_3(\JR::i32($displayInfo->getLastWidth_0() - $halfWidth), $y, $ownerLayerInterface->getZP_0());
        }
        if (($y < \JR::i32(-$halfHeight))) {
            $ownerLayerInterface->setPosition_3($x, \JR::i32($displayInfo->getLastHeight_0() - $halfHeight), $ownerLayerInterface->getZP_0());
        }
    }
}

\org\allbinary\game\ag\ai\ScrollOverAtHalfAI::jclinit();

