<?php
// Generated Code Do Not Modify
namespace org\allbinary\physics\movement;

class PreciseConstantVelocityMovement extends \org\allbinary\physics\movement\BasicConstantVelocityMovement {
    public $accumulatedX = 0;
    public $accumulatedY = 0;
    public $accumulatedZ = 0;
    public $factorValue = 0;
    public static $jci_PreciseConstantVelocityMovement = false;

    public static function jclinit() {
        if (self::$jci_PreciseConstantVelocityMovement) {
            return;
        }
        self::$jci_PreciseConstantVelocityMovement = true;
    }

    public function initFields_PreciseConstantVelocityMovement() {
        $this->factorValue = \org\allbinary\logic\math\ScaleFactorFactory::getInstance_0()->DEFAULT_SCALE_VALUE;
        return $this;
    }
    public function jinit_PreciseConstantVelocityMovement_2($basicDecimal, $velocityProperties) {
        $this->jinit_BasicConstantVelocityMovement_2($basicDecimal, $velocityProperties);
        $this->initFields_PreciseConstantVelocityMovement();
        return $this;
    }
    public function init_3($speedBasicDecimal, $angle, $otherAngle) {
    }
    public function process_1($layer) {
        $mathUtil = \org\allbinary\logic\math\MathUtil::getInstance_0();
        $velocityProperties = $this->getVelocityProperties_0();
        $this->accumulatedX = \JR::i32((\JR::ladd($this->accumulatedX, $velocityProperties->getVelocityXBasicDecimalP_0()->getUnscaled_0())));
        $this->accumulatedY = \JR::i32((\JR::ladd($this->accumulatedY, $velocityProperties->getVelocityYBasicDecimalP_0()->getUnscaled_0())));
        $this->accumulatedZ = \JR::i32((\JR::ladd($this->accumulatedZ, $velocityProperties->getVelocityZBasicDecimalP_0()->getUnscaled_0())));
        $layer->moveDXYZ_3(\JR::idiv($this->accumulatedX, $this->factorValue), \JR::idiv($this->accumulatedY, $this->factorValue), \JR::idiv($this->accumulatedZ, $this->factorValue));
        if (($mathUtil->abs_1($this->accumulatedX) > $this->factorValue)) {
            $this->accumulatedX = 0;
        }
        if (($mathUtil->abs_1($this->accumulatedY) > $this->factorValue)) {
            $this->accumulatedY = 0;
        }
        if (($mathUtil->abs_1($this->accumulatedZ) > $this->factorValue)) {
            $this->accumulatedZ = 0;
        }
    }
}

\org\allbinary\physics\movement\PreciseConstantVelocityMovement::jclinit();

