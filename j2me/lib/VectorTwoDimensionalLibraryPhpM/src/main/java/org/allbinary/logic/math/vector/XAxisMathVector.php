<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\math\vector;

class XAxisMathVector extends \org\allbinary\logic\math\vector\MathVector {
    public static $jci_XAxisMathVector = false;

    public static function jclinit() {
        if (self::$jci_XAxisMathVector) {
            return;
        }
        self::$jci_XAxisMathVector = true;
    }

    public function initFields_XAxisMathVector() {
        return $this;
    }
    public function jinit_XAxisMathVector_2($magnitudeBasicDecimal, $direction) {
        $this->jinit_MathVector_2($magnitudeBasicDecimal, $direction);
        $this->initFields_XAxisMathVector();
        $this->calculate_0();
        return $this;
    }
    public function calculate_0() {
        $result = \org\allbinary\logic\math\vector\YAxisMathVectorUtil::calculate_2($this->getMagnitude_0()->getUnscaled_0(), $this->getDirection_0());
        $this->resultBasicDecimal = (new \org\allbinary\logic\math\BasicDecimal())->jinit_BasicDecimal_1($result);
    }
}

\org\allbinary\logic\math\vector\XAxisMathVector::jclinit();

