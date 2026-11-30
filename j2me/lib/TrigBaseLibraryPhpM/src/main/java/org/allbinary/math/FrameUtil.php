<?php
// Generated Code Do Not Modify
namespace org\allbinary\math;

class FrameUtil extends \java\lang\Object_ {
    public static $jci_FrameUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_FrameUtil) {
            return;
        }
        self::$jci_FrameUtil = true;
        self::$instance = (new \org\allbinary\math\FrameUtil())->jinit_FrameUtil_0();
    }

    public function initFields_FrameUtil() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_FrameUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_FrameUtil();
        return $this;
    }
    public function getFrameForAngle_2($angle, $angleIncrement) {
        return \JR::idiv($this->adjustAngleToFrameAngle_1($angle), $angleIncrement);
    }
    public function getFrameAngle_2($frame, $angleIncrement) {
        $frameAngle = \JR::i32(\JR::i32($angleIncrement * $frame) - 90);
        return $this->adjustAngleToFrameAngle_1($frameAngle);
    }
    public function adjustAngleToFrameAngle_1($currentAngle) {
        $angleFactory = \org\allbinary\math\AngleFactory::getInstance_0();
        if (($currentAngle > 359)) {
            $currentAngle = (\JR::i32($currentAngle - $angleFactory->TOTAL_ANGLE));
            while (($currentAngle > 359)) {
                $currentAngle = (\JR::i32($currentAngle - $angleFactory->TOTAL_ANGLE));
            }
        }
        if (($currentAngle < 0)) {
            $currentAngle = (\JR::i32($currentAngle + $angleFactory->TOTAL_ANGLE));
            while (($currentAngle < 0)) {
                $currentAngle = (\JR::i32($currentAngle + $angleFactory->TOTAL_ANGLE));
            }
        }
        return $currentAngle;
    }
}

\org\allbinary\math\FrameUtil::jclinit();

