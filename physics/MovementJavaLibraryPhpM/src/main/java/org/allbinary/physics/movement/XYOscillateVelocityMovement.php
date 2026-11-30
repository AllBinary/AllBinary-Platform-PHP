<?php
// Generated Code Do Not Modify
namespace org\allbinary\physics\movement;

class XYOscillateVelocityMovement extends \org\allbinary\physics\movement\BasicConstantVelocityMovement {
    public $oscillateMin = 0;
    public $oscillateMax = 0;
    public $oscillate = 0;
    public $oscillatePositive = false;
    public static $jci_XYOscillateVelocityMovement = false;

    public static function jclinit() {
        if (self::$jci_XYOscillateVelocityMovement) {
            return;
        }
        self::$jci_XYOscillateVelocityMovement = true;
    }

    public function initFields_XYOscillateVelocityMovement() {
        return $this;
    }
    public function jinit_XYOscillateVelocityMovement_3($speedBasicDecimal, $oscillateMin, $oscillateMax) {
        $this->jinit_BasicConstantVelocityMovement_2($speedBasicDecimal, (new \org\allbinary\game\physics\velocity\VelocityProperties())->jinit_VelocityProperties_2(\JR::i32($speedBasicDecimal->getUnscaled_0()), \JR::i32($speedBasicDecimal->getUnscaled_0())));
        $this->initFields_XYOscillateVelocityMovement();
        $this->oscillateMin = $oscillateMin;
        $this->oscillateMax = $oscillateMax;
        return $this;
    }
    public function process_1($layer) {
        parent::process_1($layer);
        if (($this->oscillate < $this->oscillateMin)) {
            $this->oscillatePositive = true;
            $this->getVelocityProperties_0()->getVelocityYBasicDecimalP_0()->addint_1(3000);
        } else if (($this->oscillate > $this->oscillateMax)) {
            $this->oscillatePositive = false;
            $this->getVelocityProperties_0()->getVelocityYBasicDecimalP_0()->subtractint_1(3000);
        }
        if ($this->oscillatePositive) {
            $this->oscillate = \JR::i32($this->oscillate + 1);
            $this->getVelocityProperties_0()->getVelocityXBasicDecimalP_0()->addint_1(5000);
        } else {
            $this->oscillate = \JR::i32($this->oscillate - 1);
            $this->getVelocityProperties_0()->getVelocityXBasicDecimalP_0()->subtractint_1(5000);
        }
    }
}

\org\allbinary\physics\movement\XYOscillateVelocityMovement::jclinit();

