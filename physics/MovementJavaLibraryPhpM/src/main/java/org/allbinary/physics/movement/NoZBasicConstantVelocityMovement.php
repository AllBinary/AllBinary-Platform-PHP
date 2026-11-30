<?php
// Generated Code Do Not Modify
namespace org\allbinary\physics\movement;

class NoZBasicConstantVelocityMovement extends \org\allbinary\physics\movement\Movement implements \org\allbinary\game\physics\velocity\VelocityInterfaceCompositeInterface {
    public $velocityProperties = null;
    public $speedBasicDecimal = null;
    public $axisMathVectorUtil = null;
    public static $jci_NoZBasicConstantVelocityMovement = false;

    public static function jclinit() {
        if (self::$jci_NoZBasicConstantVelocityMovement) {
            return;
        }
        self::$jci_NoZBasicConstantVelocityMovement = true;
    }

    public function initFields_NoZBasicConstantVelocityMovement() {
        $this->speedBasicDecimal = \org\allbinary\logic\math\BasicDecimal::$ZERO_BIGDECIMAL;
        $this->axisMathVectorUtil = \org\allbinary\logic\math\vector\AxisMathVectorUtil::getInstance_0();
        return $this;
    }
    public function jinit_NoZBasicConstantVelocityMovement_2($basicDecimal, $velocityProperties) {
        $this->jinit_Movement_0();
        $this->initFields_NoZBasicConstantVelocityMovement();
        $this->setSpeedBasicDecimal_1($basicDecimal);
        $this->velocityProperties = $velocityProperties;
        return $this;
    }
    public function init_3($speedBasicDecimal, $angle, $otherAngle) {
        $this->speedBasicDecimal = $speedBasicDecimal;
        $angleFactory = \org\allbinary\math\AngleFactory::getInstance_0();
        $this->velocityProperties->setVelocityWithBigDecimal_3($speedBasicDecimal, $angleFactory->getAt_1($angle), $angleFactory->getAt_1($otherAngle));
    }
    public function moveOutsideRadius_4($layer, $radius, $angle, $otherAngle) {
        $scaleFactorValue = $this->speedBasicDecimal->getScaledFactorValue_0();
        $xVector = \JR::i32((\JR::ldiv($this->axisMathVectorUtil->calculateX_2($radius, $angle), $scaleFactorValue)));
        $yVector = \JR::i32((\JR::ldiv($this->axisMathVectorUtil->calculateY_2($radius, $angle), $scaleFactorValue)));
        $layer->moveDXYZ_3($xVector, $yVector, 0);
    }
    public function process_1($layer) {
        $layer->moveDXYZ_3($this->velocityProperties->getVelocityXBasicDecimalP_0()->getScaled_0(), $this->velocityProperties->getVelocityYBasicDecimalP_0()->getScaled_0(), 0);
    }
    public function toString_0() {
        return $this->velocityProperties->toString_0();
    }
    public function stop_0() {
        $this->velocityProperties->zero_0();
    }
    public function getVelocityProperties_0() {
        return $this->velocityProperties;
    }
    public function setVelocityProperties_1($velocityProperties) {
        $this->velocityProperties = $velocityProperties;
    }
    public function setSpeedBasicDecimal_1($speedBasicDecimal) {
        $this->speedBasicDecimal = $speedBasicDecimal;
    }
    public function getSpeedBasicDecimal_0() {
        return $this->speedBasicDecimal;
    }
}

\org\allbinary\physics\movement\NoZBasicConstantVelocityMovement::jclinit();

