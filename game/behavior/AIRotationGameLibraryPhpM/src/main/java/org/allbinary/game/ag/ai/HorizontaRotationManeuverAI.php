<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\ag\ai;

class HorizontaRotationManeuverAI extends \org\allbinary\game\ai\BasicAI implements \org\allbinary\ai\ArtificialIntelligenceTransitionInterface {
    public $circularIndexUtil = null;
    public $currentSpeedDivisor = 0;
    public $rotationAnimationInterface = null;
    public $baseVelocityInterface = null;
    public $velocityInterface = null;
    public static $jci_HorizontaRotationManeuverAI = false;

    public static function jclinit() {
        if (self::$jci_HorizontaRotationManeuverAI) {
            return;
        }
        self::$jci_HorizontaRotationManeuverAI = true;
    }

    public function initFields_HorizontaRotationManeuverAI() {
        $this->circularIndexUtil = \org\allbinary\util\CircularIndexUtil::createInstanceAt_2(10, \java\lang\Integer::$MAX_VALUE);
        $this->currentSpeedDivisor = 5;
        return $this;
    }
    public function jinit_HorizontaRotationManeuverAI_2($ownerLayerInterface, $gameInput) {
        $this->jinit_BasicAI_2($ownerLayerInterface, $gameInput);
        $this->initFields_HorizontaRotationManeuverAI();
        $rotationAnimationInterfaceCompositeInterface = $this->getOwnerLayerInterface_0();
        $this->rotationAnimationInterface = $rotationAnimationInterfaceCompositeInterface->getRotationAnimationInterface_0();
        $velocityInterfaceCompositeInterface = $this->getOwnerLayerInterface_0();
        $this->baseVelocityInterface = $velocityInterfaceCompositeInterface->getVelocityProperties_0();
        $this->velocityInterface = $this->baseVelocityInterface;
        $rotationAnimationInterface = $this->rotationAnimationInterface;
        $angleIncrementInfo = $rotationAnimationInterface->getAngleInfoP_0()->getAngleIncrementInfo_0();
        $rotationAnimationInterfaceCompositeInterface->setFrame_1(\JV::intValue_0($angleIncrementInfo->RIGHT_FRAME));
        return $this;
    }
    public function transition_0() {
        $rotationAnimationInterface = $this->rotationAnimationInterface;
        $angleIncrementInfo = $rotationAnimationInterface->getAngleInfoP_0()->getAngleIncrementInfo_0();
        $rotationAnimationInterfaceCompositeInterface = $this->getOwnerLayerInterface_0();
        $rotationAnimationInterfaceCompositeInterface->setFrame_1(\JV::intValue_0($angleIncrementInfo->RIGHT_FRAME));
        $allbinaryLayer = $this->getOwnerLayerInterface_0();
        $allbinaryLayer->setPosition_3($allbinaryLayer->getXP_0(), 1, $allbinaryLayer->getZP_0());
    }
    public function processAI_1($allBinaryLayerManager) {
        $rotationAnimationInterface = ($this->rotationAnimationInterface);
        $angleIncrementInfo = $rotationAnimationInterface->getAngleInfoP_0()->getAngleIncrementInfo_0();
        $frame = $this->rotationAnimationInterface->getFrame_0();
        $ownerLayerInterface = $this->getOwnerLayerInterface_0();
        if (((\JR::i32($ownerLayerInterface->getXP_0() - $ownerLayerInterface->getWidth_0()) <= 0) && ($frame == \JV::intValue_0($angleIncrementInfo->LEFT_FRAME)))) {
            $this->reverse_0();
            $this->drop_0();
        }
        $displayInfo = \org\allbinary\graphics\displayable\DisplayInfoSingleton::getInstance_0();
        if (((\JR::i32($ownerLayerInterface->getX2_0() + $ownerLayerInterface->getWidth_0()) > $displayInfo->getLastWidth_0()) && ($frame == \JV::intValue_0($angleIncrementInfo->RIGHT_FRAME)))) {
            $this->reverse_0();
            $this->accelerate_0();
            $this->drop_0();
        }
        $index = $this->circularIndexUtil->getIndex_0();
        if (((\JR::irem($index, $this->currentSpeedDivisor) == 0) && (\JR::irem($index, 2) == 0))) {
            parent::processKeyAI_1(\javax\microedition\lcdui\Canvas::$UP);
            $this->velocityInterface->limitMaxXYVelocity_1(\JR::idiv($this->velocityInterface->getMaxForwardVelocity_0(), $this->currentSpeedDivisor));
        }
        $this->circularIndexUtil->next_0();
        if (($frame == \JV::intValue_0($angleIncrementInfo->LEFT_FRAME))) {
            parent::processKeyAI_1(\javax\microedition\lcdui\Canvas::$KEY_NUM0);
        } else if (($frame == \JV::intValue_0($angleIncrementInfo->RIGHT_FRAME))) {
            parent::processKeyAI_1(\javax\microedition\lcdui\Canvas::$KEY_POUND);
        }
    }
    public function reverse_0() {
        $rotationAnimationInterface = $this->rotationAnimationInterface;
        $angleIncrementInfo = $rotationAnimationInterface->getAngleInfoP_0()->getAngleIncrementInfo_0();
        $frame = $this->rotationAnimationInterface->getFrame_0();
        if (($frame == \JV::intValue_0($angleIncrementInfo->LEFT_FRAME))) {
            $rotationAnimationInterfaceCompositeInterface = $this->getOwnerLayerInterface_0();
            $rotationAnimationInterfaceCompositeInterface->setFrame_1(\JV::intValue_0($angleIncrementInfo->RIGHT_FRAME));
            $this->baseVelocityInterface->zero_0();
        } else if (($frame == \JV::intValue_0($angleIncrementInfo->RIGHT_FRAME))) {
            $rotationAnimationInterfaceCompositeInterface = $this->getOwnerLayerInterface_0();
            $rotationAnimationInterfaceCompositeInterface->setFrame_1(\JV::intValue_0($angleIncrementInfo->LEFT_FRAME));
            $this->baseVelocityInterface->zero_0();
        }
    }
    public function accelerate_0() {
        if (($this->currentSpeedDivisor > 1)) {
            $this->currentSpeedDivisor = \JR::i32($this->currentSpeedDivisor - 1);
        }
    }
    public function drop_0() {
        $displayInfo = \org\allbinary\graphics\displayable\DisplayInfoSingleton::getInstance_0();
        $ownerLayerInterface = $this->getOwnerLayerInterface_0();
        $y = $ownerLayerInterface->getYP_0();
        if ((\JR::i32($ownerLayerInterface->getY2_0() + $ownerLayerInterface->getHeight_0()) > $displayInfo->getLastHeight_0())) {
            $y = 0;
        } else {
            $y = \JR::i32($y + \JR::i32($ownerLayerInterface->getHeight_0() + 1));
        }
        $ownerLayerInterface->setPosition_3($ownerLayerInterface->getXP_0(), $y, $ownerLayerInterface->getZP_0());
    }
    public function getId_0() {
        return \org\allbinary\ai\ArtificialIntelligence::$AI_ID;
    }
}

\org\allbinary\game\ag\ai\HorizontaRotationManeuverAI::jclinit();

