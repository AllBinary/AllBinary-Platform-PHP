<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation;

class NullRotationAnimation extends \org\allbinary\animation\RotationAnimation {
    public static $jci_NullRotationAnimation = false;

    public static function jclinit() {
        if (self::$jci_NullRotationAnimation) {
            return;
        }
        self::$jci_NullRotationAnimation = true;
    }

    public function initFields_NullRotationAnimation() {
        return $this;
    }
    public static function createTotalAngle_3($angleInfo, $totalAngle, $animationBehavior) {
        return (new \org\allbinary\animation\NullRotationAnimation())->jinit_NullRotationAnimation_3($angleInfo, \org\allbinary\util\CircularIndexUtil::createInstance_1(\JR::idiv($totalAngle, $angleInfo->getAngleIncrementInfo_0()->getAngleIncrement_0())), $animationBehavior);
    }
    public static function createQuarter_1($animationBehavior) {
        return (new \org\allbinary\animation\NullRotationAnimation())->jinit_NullRotationAnimation_3(\org\allbinary\math\AngleInfo::getInstance_1(\org\allbinary\math\AngleFactory::getInstance_0()->QUARTER_TOTAL_ANGLE), \org\allbinary\util\CircularIndexUtil::createInstance_1(4), $animationBehavior);
    }
    public function jinit_NullRotationAnimation_3($angleInfo, $circularIndexUtil, $animationBehavior) {
        $this->jinit_RotationAnimation_3($angleInfo, $circularIndexUtil, $animationBehavior);
        $this->initFields_NullRotationAnimation();
        return $this;
    }
    public function getAnimationSize_0() {
        return 0;
    }
}

\org\allbinary\animation\NullRotationAnimation::jclinit();

