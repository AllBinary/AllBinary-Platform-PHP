<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\ag\ai;

class UpDownVectorAI extends \org\allbinary\game\ai\BasicAI {
    public $velocityInterface = null;
    public $index = 0;
    public static $jci_UpDownVectorAI = false;

    public static function jclinit() {
        if (self::$jci_UpDownVectorAI) {
            return;
        }
        self::$jci_UpDownVectorAI = true;
    }

    public function initFields_UpDownVectorAI() {
        $this->index = 0;
        return $this;
    }
    public function jinit_UpDownVectorAI_2($ownerLayerInterface, $gameInput) {
        $this->jinit_BasicAI_2($ownerLayerInterface, $gameInput);
        $this->initFields_UpDownVectorAI();
        $velocityInterfaceCompositeInterface = $this->getOwnerLayerInterface_0();
        $this->velocityInterface = $velocityInterfaceCompositeInterface->getVelocityProperties_0();
        $this->velocityInterface->getVelocityYBasicDecimalP_0()->setint_1(0);
        return $this;
    }
    public function processAI_1($allBinaryLayerManager) {
        $y = \JR::i32($this->getOwnerLayerInterface_0()->getHeight_0() * 270);
        if (($this->index < 5)) {
            $basicDecimal = $this->velocityInterface->getVelocityYBasicDecimalP_0();
            $basicDecimal->setint_1(0);
            $basicDecimal->addint_1($y);
            $this->index = \JR::i32($this->index + 1);
        } else if (($this->index < 10)) {
            $basicDecimal = $this->velocityInterface->getVelocityYBasicDecimalP_0();
            $basicDecimal->setint_1(0);
            $basicDecimal->subtractint_1($y);
            $this->index = \JR::i32($this->index + 1);
        } else {
            $this->index = 0;
            $this->processAI_1($allBinaryLayerManager);
        }
    }
}

\org\allbinary\game\ag\ai\UpDownVectorAI::jclinit();

