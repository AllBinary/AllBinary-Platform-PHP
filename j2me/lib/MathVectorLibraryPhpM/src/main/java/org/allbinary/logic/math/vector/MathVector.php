<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\math\vector;

class MathVector extends \java\lang\Object_ implements \org\allbinary\logic\math\vector\MathVectorInterface {
    public $magnitudeBasicDecimal = null;
    public $direction = 0;
    public $resultBasicDecimal = null;
    public static $jci_MathVector = false;

    public static function jclinit() {
        if (self::$jci_MathVector) {
            return;
        }
        self::$jci_MathVector = true;
    }

    public function initFields_MathVector() {
        return $this;
    }
    public function jinit_MathVector_2($magnitudeBasicDecimal, $direction) {
        $this->jinit_Object_0();
        $this->initFields_MathVector();
        $this->magnitudeBasicDecimal = $magnitudeBasicDecimal;
        $this->direction = $direction;
        return $this;
    }
    public function getMagnitude_0() {
        return $this->magnitudeBasicDecimal;
    }
    public function getDirection_0() {
        return $this->direction;
    }
    public function getResult_0() {
        return $this->resultBasicDecimal;
    }
}

\org\allbinary\logic\math\vector\MathVector::jclinit();

