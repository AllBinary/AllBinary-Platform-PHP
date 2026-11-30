<?php
// Generated Code Do Not Modify
namespace org\allbinary\vector;

class PointsUtil extends \java\lang\Object_ {
    public static $jci_PointsUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_PointsUtil) {
            return;
        }
        self::$jci_PointsUtil = true;
        self::$instance = (new \org\allbinary\vector\PointsUtil())->jinit_PointsUtil_0();
    }

    public function initFields_PointsUtil() {
        return $this;
    }

    public function jinit_PointsUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_PointsUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function adjustXY_3($points, $x, $y) {
        $size = \count($points);
        $newPoints = \JR::newArray3($size, 0, 0, 0);
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $size2 = \count($points[$index]);
            $newPoints[$index] = \JR::newArray2($size2, 2, 0);
            $index2 = 0;
            for (; ($index2 < $size2); $index2 = \JR::i32($index2 + 1)) {
                if (($points[$index][$index2][0] != 1000)) {
                    $newPoints[$index][$index2][0] = \JR::arith('PLUS', $points[$index][$index2][0], $x);
                    $newPoints[$index][$index2][1] = \JR::arith('PLUS', $points[$index][$index2][1], $y);
                } else {
                    $newPoints[$index][$index2][0] = 1000;
                    $newPoints[$index][$index2][1] = 1000;
                }
            }
        }
        return $newPoints;
    }
    public function adjust_2($points, $both) {
        return $this->adjust_3($points, $both, $both);
    }
    public function adjust_3($points, $x, $y) {
        $newPoints = \JR::newArray2(\count($points), 2, 0);
        $index2 = 0;
        for (; ($index2 < \count($points)); $index2 = \JR::i32($index2 + 1)) {
            if (($points[$index2][0] != 1000)) {
                $newPoints[$index2][0] = \JR::arith('PLUS', $points[$index2][0], $x);
                $newPoints[$index2][1] = \JR::arith('PLUS', $points[$index2][1], $y);
            } else {
                $newPoints[$index2][0] = 1000;
                $newPoints[$index2][1] = 1000;
            }
        }
        return $newPoints;
    }
}

\org\allbinary\vector\PointsUtil::jclinit();

