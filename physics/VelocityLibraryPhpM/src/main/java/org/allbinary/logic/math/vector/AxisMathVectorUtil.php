<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\math\vector;

class AxisMathVectorUtil extends \java\lang\Object_ {
    public $noDecimalTrigTable = null;
    public static $jci_AxisMathVectorUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_AxisMathVectorUtil) {
            return;
        }
        self::$jci_AxisMathVectorUtil = true;
        self::$instance = (new \org\allbinary\logic\math\vector\AxisMathVectorUtil())->jinit_AxisMathVectorUtil_0();
    }

    public function initFields_AxisMathVectorUtil() {
        $this->noDecimalTrigTable = \org\allbinary\math\NoDecimalTrigTable::getInstance_0();
        return $this;
    }

    public function jinit_AxisMathVectorUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_AxisMathVectorUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function calculateX_2($magnitude, $angle) {
        return \JR::ldiv(\JR::lmul($magnitude, $this->noDecimalTrigTable->cos_1($angle)), 10);
    }
    public function calculateY_2($magnitude, $angle) {
        return \JR::ldiv(\JR::lmul($magnitude, $this->noDecimalTrigTable->sin_1($angle)), 10);
    }
    public function calculateZ_2($magnitude, $otherAngle) {
        return \JR::ldiv(\JR::lmul($magnitude, $this->noDecimalTrigTable->sin_1($otherAngle)), 10);
    }
}

\org\allbinary\logic\math\vector\AxisMathVectorUtil::jclinit();

