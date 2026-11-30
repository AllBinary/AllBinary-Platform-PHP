<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\physics\velocity;

class DragVelocityBehavior extends \org\allbinary\game\physics\velocity\VelocityBehaviorBase {
    public static $jci_DragVelocityBehavior = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_DragVelocityBehavior) {
            return;
        }
        self::$jci_DragVelocityBehavior = true;
        self::$instance = (new \org\allbinary\game\physics\velocity\DragVelocityBehavior())->jinit_DragVelocityBehavior_0();
    }

    public function initFields_DragVelocityBehavior() {
        return $this;
    }

    public function jinit_DragVelocityBehavior_0() {
        $this->jinit_VelocityBehaviorBase_0();
        $this->initFields_DragVelocityBehavior();
        return $this;
    }
    public function reduce_3($velocityProperties, $nominator, $denominator) {
        if (($velocityProperties->getVelocityXBasicDecimalP_0()->getUnscaled_0() != 0)) {
            $basicDecimal = $velocityProperties->getVelocityXBasicDecimalP_0();
            $basicDecimal->multiplyint_1($nominator);
            $basicDecimal->divideint_1($denominator);
        }
        if (($velocityProperties->getVelocityYBasicDecimalP_0()->getUnscaled_0() != 0)) {
            $basicDecimal = $velocityProperties->getVelocityYBasicDecimalP_0();
            $basicDecimal->multiplyint_1($nominator);
            $basicDecimal->divideint_1($denominator);
        }
    }
    public function reduceX_3($velocityProperties, $nominator, $denominator) {
        $basicDecimal = $velocityProperties->getVelocityXBasicDecimalP_0();
        if (($basicDecimal->getUnscaled_0() != 0)) {
            $basicDecimal->multiplyint_1($nominator);
            $basicDecimal->divideint_1($denominator);
        }
    }
    public function reduceY_3($velocityProperties, $nominator, $denominator) {
        if (($velocityProperties->getVelocityYBasicDecimalP_0()->getUnscaled_0() != 0)) {
            $basicDecimal = $velocityProperties->getVelocityYBasicDecimalP_0();
            $basicDecimal->multiplyint_1($nominator);
            $basicDecimal->divideint_1($denominator);
        }
    }
}

\org\allbinary\game\physics\velocity\DragVelocityBehavior::jclinit();

