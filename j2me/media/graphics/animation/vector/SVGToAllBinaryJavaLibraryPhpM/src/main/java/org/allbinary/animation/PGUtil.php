<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation;

class PGUtil extends \java\lang\Object_ {
    public static $jci_PGUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_PGUtil) {
            return;
        }
        self::$jci_PGUtil = true;
        self::$instance = (new \org\allbinary\animation\PGUtil())->jinit_PGUtil_0();
    }

    public function initFields_PGUtil() {
        return $this;
    }

    public function jinit_PGUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_PGUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function flattenCubicBezier_12($x0, $y0, $x1, $y1, $x2, $y2, $x3, $y3, $outX, $outY, $count, $maxPoints) {
        $fixedPoint = \org\allbinary\animation\FixedPoint::getInstance_0();
        $steps = 10;
        $i = 1;
        for (; ($i <= $steps); $i = \JR::i32($i + 1)) {
            $t = $fixedPoint->div_2($fixedPoint->toFixed_1(((float) ($i))), $fixedPoint->toFixed_1($steps));
            $mt = \JR::i32($fixedPoint->ONE - $t);
            $mt3 = $fixedPoint->mul_2($fixedPoint->mul_2($mt, $mt), $mt);
            $mt2t3 = \JR::i32(3 * $fixedPoint->mul_2($fixedPoint->mul_2($mt, $mt), $t));
            $mtt23 = \JR::i32(3 * $fixedPoint->mul_2($fixedPoint->mul_2($mt, $t), $t));
            $t3 = $fixedPoint->mul_2($fixedPoint->mul_2($t, $t), $t);
            $x = \JR::i32(\JR::i32(\JR::i32($fixedPoint->mul_2($mt3, $x0) + $fixedPoint->mul_2($mt2t3, $x1)) + $fixedPoint->mul_2($mtt23, $x2)) + $fixedPoint->mul_2($t3, $x3));
            $y = \JR::i32(\JR::i32(\JR::i32($fixedPoint->mul_2($mt3, $y0) + $fixedPoint->mul_2($mt2t3, $y1)) + $fixedPoint->mul_2($mtt23, $y2)) + $fixedPoint->mul_2($t3, $y3));
            if (($count[0] < $maxPoints)) {
                $outX[$count[0]] = $x;
                $outY[$count[0]] = $y;
                $count[0] = \JR::i32($count[0] + 1);
            }
        }
    }
}

\org\allbinary\animation\PGUtil::jclinit();

