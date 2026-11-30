<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\math;

class MathUtil extends \java\lang\Object_ {
    public $ACCURACY = 0;
    public static $jci_MathUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_MathUtil) {
            return;
        }
        self::$jci_MathUtil = true;
        self::$instance = (new \org\allbinary\logic\math\MathUtil())->jinit_MathUtil_0();
    }

    public function initFields_MathUtil() {
        $this->ACCURACY = 100;
        return $this;
    }

    public function jinit_MathUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_MathUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function getTotalDigits_1($digits) {
        $total = 0;
        while (($digits > 0)) {
            $digits = \JR::idiv($digits, 10);
            $total = \JR::i32($total + 1);
        }
        return $total;
    }
    public function sqrt_1($value) {
        if (($value <= 1)) {
            return $value;
        }
        $accumulated = \JR::shr($value, 1);
        $result = \JR::shr((\JR::i32($accumulated + (\JR::idiv($value, $accumulated)))), 1);
        do {
            $accumulated = $result;
            $result = \JR::shr((\JR::i32($accumulated + (\JR::idiv($value, $accumulated)))), 1);
        } while (($accumulated > $result));
        return $accumulated;
    }
    public function sqrtd_1($x) {
        if (($x == 0)) {
            return ((float) (\JR::f32(0.0)));
        }
        if (($x < 0)) {
            return ((float) ((-\JR::f32(1.0))));
        }
        $result = ((float) ($x));
        $index = 0;
        for (; ($index < $this->ACCURACY); $index = \JR::i32($index + 1)) {
            $result = \JR::ddiv((($result + (\JR::ddiv(((float) ($x)), $result)))), 2.0);
        }
        return $result;
    }
    public function abs_1($value) {
        return ((($value < 0)) ? \JR::i32(-$value) : $value);
    }
    public function abslong_1($value) {
        return ((($value < 0)) ? \JR::lneg($value) : $value);
    }
    public function min_2($value, $value2) {
        return ((($value <= $value2)) ? $value : $value2);
    }
    public function max_2($value, $value2) {
        return ((($value >= $value2)) ? $value : $value2);
    }
}

\org\allbinary\logic\math\MathUtil::jclinit();

