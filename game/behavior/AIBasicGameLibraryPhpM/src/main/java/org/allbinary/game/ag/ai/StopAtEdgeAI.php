<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\ag\ai;

class StopAtEdgeAI extends \org\allbinary\game\ai\BasicAI {
    public static $jci_StopAtEdgeAI = false;

    public static function jclinit() {
        if (self::$jci_StopAtEdgeAI) {
            return;
        }
        self::$jci_StopAtEdgeAI = true;
    }

    public function initFields_StopAtEdgeAI() {
        return $this;
    }
    public function jinit_StopAtEdgeAI_2($ownerLayerInterface, $gameInput) {
        $this->jinit_BasicAI_2($ownerLayerInterface, $gameInput);
        $this->initFields_StopAtEdgeAI();
        return $this;
    }
    public function processAI_1($allBinaryLayerManager) {
        $ownerLayerInterface = $this->getOwnerLayerInterface_0();
        $velocityInterfaceCompositeInterface = ($ownerLayerInterface);
        $velocityProperties = $velocityInterfaceCompositeInterface->getVelocityProperties_0();
        $x = $ownerLayerInterface->getXP_0();
        $y = $ownerLayerInterface->getYP_0();
        $x2 = $ownerLayerInterface->getX2_0();
        $y2 = $ownerLayerInterface->getY2_0();
        $width = $ownerLayerInterface->getWidth_0();
        $height = $ownerLayerInterface->getHeight_0();
        $displayInfo = \org\allbinary\graphics\displayable\DisplayInfoSingleton::getInstance_0();
        if ((\JR::i32($x2 + $velocityProperties->getVelocityXBasicDecimalP_0()->getScaled_0()) > $displayInfo->getLastWidth_0())) {
            $ownerLayerInterface->setPosition_3(\JR::i32($displayInfo->getLastWidth_0() - $width), $y, $ownerLayerInterface->getZP_0());
            $velocityProperties->getVelocityYBasicDecimalP_0()->setint_1(0);
        }
        if ((\JR::i32($y2 + $velocityProperties->getVelocityYBasicDecimalP_0()->getScaled_0()) > $displayInfo->getLastHeight_0())) {
            $ownerLayerInterface->setPosition_3($x, \JR::i32($displayInfo->getLastHeight_0() - $height), $ownerLayerInterface->getZP_0());
            $velocityProperties->getVelocityXBasicDecimalP_0()->setint_1(0);
        }
        if ((\JR::i32($x + $velocityProperties->getVelocityXBasicDecimalP_0()->getScaled_0()) < 0)) {
            $ownerLayerInterface->setPosition_3(0, $y, $ownerLayerInterface->getZP_0());
            $velocityProperties->getVelocityYBasicDecimalP_0()->setint_1(0);
        }
        if ((\JR::i32($y + $velocityProperties->getVelocityYBasicDecimalP_0()->getScaled_0()) < 0)) {
            $ownerLayerInterface->setPosition_3($x, 0, $ownerLayerInterface->getZP_0());
            $velocityProperties->getVelocityXBasicDecimalP_0()->setint_1(0);
        }
    }
}

\org\allbinary\game\ag\ai\StopAtEdgeAI::jclinit();

