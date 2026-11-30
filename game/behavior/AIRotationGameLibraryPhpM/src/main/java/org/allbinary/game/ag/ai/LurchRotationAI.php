<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\ag\ai;

class LurchRotationAI extends \org\allbinary\game\ag\ai\tactical\LurchAI {
    public $rotationAnimationInterface = null;
    public static $jci_LurchRotationAI = false;

    public static function jclinit() {
        if (self::$jci_LurchRotationAI) {
            return;
        }
        self::$jci_LurchRotationAI = true;
    }

    public function initFields_LurchRotationAI() {
        return $this;
    }
    public function jinit_LurchRotationAI_2($ownerLayerInterface, $gameInput) {
        $this->jinit_LurchAI_2($ownerLayerInterface, $gameInput);
        $this->initFields_LurchRotationAI();
        $rotationAnimationInterfaceCompositeInterface = $this->getOwnerLayerInterface_0();
        $this->rotationAnimationInterface = $rotationAnimationInterfaceCompositeInterface->getRotationAnimationInterface_0();
        $this->update_0();
        return $this;
    }
    public function reverse_0() {
        parent::reverse_0();
        $this->update_0();
    }
    public function update_0() {
        if (($this->currentRelativeAngle == 0)) {
            $rotationAnimationInterface = $this->rotationAnimationInterface;
            $angleIncrementInfo = $rotationAnimationInterface->getAngleInfoP_0()->getAngleIncrementInfo_0();
            $rotationAnimationInterfaceCompositeInterface = $this->getOwnerLayerInterface_0();
            $rotationAnimationInterfaceCompositeInterface->setFrame_1(\JV::intValue_0($angleIncrementInfo->RIGHT_FRAME));
        } else if (($this->currentRelativeAngle == 180)) {
            $rotationAnimationInterface = $this->rotationAnimationInterface;
            $angleIncrementInfo = $rotationAnimationInterface->getAngleInfoP_0()->getAngleIncrementInfo_0();
            $rotationAnimationInterfaceCompositeInterface = $this->getOwnerLayerInterface_0();
            $rotationAnimationInterfaceCompositeInterface->setFrame_1(\JV::intValue_0($angleIncrementInfo->LEFT_FRAME));
        }
    }
}

\org\allbinary\game\ag\ai\LurchRotationAI::jclinit();

