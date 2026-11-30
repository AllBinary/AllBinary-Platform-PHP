<?php
// Generated Code Do Not Modify
namespace org\allbinary\physics\movement;

class ConstantVelocityNotifyViewChangeMovement extends \org\allbinary\physics\movement\Movement {
    public $basicVelocityProperties = null;
    public $speedBasicDecimal = null;
    public $axisMathVectorUtil = null;
    public static $jci_ConstantVelocityNotifyViewChangeMovement = false;

    public static function jclinit() {
        if (self::$jci_ConstantVelocityNotifyViewChangeMovement) {
            return;
        }
        self::$jci_ConstantVelocityNotifyViewChangeMovement = true;
    }

    public function initFields_ConstantVelocityNotifyViewChangeMovement() {
        $this->axisMathVectorUtil = \org\allbinary\logic\math\vector\AxisMathVectorUtil::getInstance_0();
        return $this;
    }
    public function jinit_ConstantVelocityNotifyViewChangeMovement_0() {
        $this->jinit_Movement_0();
        $this->initFields_ConstantVelocityNotifyViewChangeMovement();
        $this->speedBasicDecimal = \org\allbinary\logic\math\BasicDecimal::$ZERO_BIGDECIMAL;
        $this->basicVelocityProperties = (new \org\allbinary\game\physics\velocity\BasicVelocityProperties())->jinit_BasicVelocityProperties_0();
        return $this;
    }
    public function init_3($speedBasicDecimal, $angle, $otherAngle) {
        $this->speedBasicDecimal = $speedBasicDecimal;
        $angleFactory = \org\allbinary\math\AngleFactory::getInstance_0();
        $this->basicVelocityProperties->setVelocityWithBigDecimal_3($speedBasicDecimal, $angleFactory->getAt_1($angle), $angleFactory->getAt_1($otherAngle));
    }
    public function moveOutsideRadius_4($layer, $radius, $angle, $otherAngle) {
        $scaleFactorValue = $this->speedBasicDecimal->getScaledFactorValue_0();
        $xVector = \JR::i32((\JR::ldiv($this->axisMathVectorUtil->calculateX_2($radius, $angle), $scaleFactorValue)));
        $yVector = \JR::i32((\JR::ldiv($this->axisMathVectorUtil->calculateY_2($radius, $angle), $scaleFactorValue)));
        $zVector = \JR::i32((\JR::ldiv($this->axisMathVectorUtil->calculateZ_2($radius, $otherAngle), $scaleFactorValue)));
        $layer->moveDXYZ_3($xVector, $yVector, $zVector);
    }
    public function process_1($layer) {
        $x = $this->basicVelocityProperties->getVelocityXBasicDecimalP_0()->getScaled_0();
        $y = $this->basicVelocityProperties->getVelocityYBasicDecimalP_0()->getScaled_0();
        $z = $this->basicVelocityProperties->getVelocityZBasicDecimalP_0()->getScaled_0();
        $layer->moveDXYZ_3($x, $y, $z);
        if (((($x != 0) || ($y != 0)) || ($z != 0))) {
            $layer->onViewPositionChangeEvent_0();
        }
    }
    public function stop_0() {
        $this->basicVelocityProperties->zero_0();
    }
}

\org\allbinary\physics\movement\ConstantVelocityNotifyViewChangeMovement::jclinit();

