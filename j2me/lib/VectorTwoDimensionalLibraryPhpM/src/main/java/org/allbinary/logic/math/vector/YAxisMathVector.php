<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\math\vector;

class YAxisMathVector extends \org\allbinary\logic\math\vector\MathVector {
    public static $jci_YAxisMathVector = false;

    public static function jclinit() {
        if (self::$jci_YAxisMathVector) {
            return;
        }
        self::$jci_YAxisMathVector = true;
    }

    public function initFields_YAxisMathVector() {
        return $this;
    }
    public function jinit_YAxisMathVector_2($magnitudeBasicDecimal, $direction) {
        $this->jinit_MathVector_2($magnitudeBasicDecimal, $direction);
        $this->initFields_YAxisMathVector();
        $this->calculate_0();
        return $this;
    }
    public function getResult_0() {
        return $this->resultBasicDecimal;
    }
    public function calculate_0() {
        $result = \org\allbinary\logic\math\vector\YAxisMathVectorUtil::calculate_2($this->getMagnitude_0()->getUnscaled_0(), $this->getDirection_0());
        $this->resultBasicDecimal = (new \org\allbinary\logic\math\BasicDecimal())->jinit_BasicDecimal_1($result);
    }
}

\org\allbinary\logic\math\vector\YAxisMathVector::jclinit();

