<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\ag\ai\tactical;

class LurchAI extends \org\allbinary\game\ai\BasicAI {
    public $currentRelativeAngle = 0;
    public $currentSpeed = 0;
    public static $jci_LurchAI = false;

    public static function jclinit() {
        if (self::$jci_LurchAI) {
            return;
        }
        self::$jci_LurchAI = true;
    }

    public function initFields_LurchAI() {
        $this->currentRelativeAngle = 0;
        return $this;
    }
    public function jinit_LurchAI_2($ownerLayerInterface, $gameInput) {
        $this->jinit_BasicAI_2($ownerLayerInterface, $gameInput);
        $this->initFields_LurchAI();
        return $this;
    }
    public function processAI_1($allBinaryLayerManager) {
        if (($this->currentSpeed == -1)) {
            $this->currentSpeed = 5;
        } else {
            $this->currentSpeed = -1;
        }
        $ownerLayerInterface = $this->getOwnerLayerInterface_0();
        $x = $ownerLayerInterface->getXP_0();
        if ((\JR::i32($ownerLayerInterface->getXP_0() - $this->currentSpeed) <= 0)) {
            $this->reverse_0();
            $this->drop_0();
        }
        if ((\JR::i32($ownerLayerInterface->getX2_0() + $this->currentSpeed) > \org\allbinary\graphics\displayable\DisplayInfoSingleton::getInstance_0()->getLastWidth_0())) {
            $this->reverse_0();
            $this->accelerate_0();
            $this->drop_0();
        }
        if (($this->currentRelativeAngle == 0)) {
            $x = \JR::i32($x + $this->currentSpeed);
        } else if (($this->currentRelativeAngle == 180)) {
            $x = \JR::i32($x - $this->currentSpeed);
        }
        $ownerLayerInterface->setPosition_3($x, $ownerLayerInterface->getYP_0(), $ownerLayerInterface->getZP_0());
        if (($this->currentRelativeAngle == 0)) {
            parent::processKeyAI_1(\javax\microedition\lcdui\Canvas::$KEY_NUM0);
        } else if (($this->currentRelativeAngle == 180)) {
            parent::processKeyAI_1(\javax\microedition\lcdui\Canvas::$KEY_POUND);
        }
    }
    public function reverse_0() {
        if (($this->currentRelativeAngle == 180)) {
            $this->currentRelativeAngle = 0;
        } else if (($this->currentRelativeAngle == 0)) {
            $this->currentRelativeAngle = 180;
        }
    }
    public function accelerate_0() {
        if (($this->currentSpeed < 20)) {
            $this->currentSpeed = \JR::i32($this->currentSpeed + 1);
        }
    }
    public function drop_0() {
        $ownerLayerInterface = $this->getOwnerLayerInterface_0();
        $y = $ownerLayerInterface->getYP_0();
        if ((\JR::i32($ownerLayerInterface->getY2_0() + $ownerLayerInterface->getHeight_0()) > \org\allbinary\graphics\displayable\DisplayInfoSingleton::getInstance_0()->getLastHeight_0())) {
            $y = 0;
        } else {
            $y = \JR::i32($y + \JR::i32($ownerLayerInterface->getHeight_0() + 1));
        }
        $ownerLayerInterface->setPosition_3($ownerLayerInterface->getXP_0(), $y, $ownerLayerInterface->getZP_0());
    }
}

\org\allbinary\game\ag\ai\tactical\LurchAI::jclinit();

