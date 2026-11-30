<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation;

class RotationAnimation extends \org\allbinary\animation\IndexedAnimation implements \org\allbinary\animation\RotationAnimationInterface {
    public $frameUtil = null;
    public $directionUtil = null;
    public $angleInfo = null;
    public $circularIndexUtil = null;
    public static $jci_RotationAnimation = false;

    public static function jclinit() {
        if (self::$jci_RotationAnimation) {
            return;
        }
        self::$jci_RotationAnimation = true;
    }

    public function initFields_RotationAnimation() {
        $this->frameUtil = \org\allbinary\math\FrameUtil::getInstance_0();
        $this->directionUtil = \org\allbinary\direction\DirectionUtil::getInstance_0();
        return $this;
    }
    public function jinit_RotationAnimation_3($angleInfo, $circularIndexUtil, $animationBehavior) {
        $this->jinit_IndexedAnimation_1($animationBehavior);
        $this->initFields_RotationAnimation();
        $this->angleInfo = $angleInfo;
        $this->circularIndexUtil = $circularIndexUtil;
        return $this;
    }
    public function nextRotationX_0() {
    }
    public function previousRotationX_0() {
    }
    public function nextRotation_0() {
        $this->angleInfo->adjustAngle_1($this->circularIndexUtil->next_0());
    }
    public function previousRotation_0() {
        $this->angleInfo->adjustAngle_1($this->circularIndexUtil->previous_0());
    }
    public function nextRotationZ_0() {
    }
    public function previousRotationZ_0() {
    }
    public function setFrame_1($index) {
        $this->circularIndexUtil->setIndex_1($index);
        $newFrame = $this->circularIndexUtil->getIndex_0();
        $this->angleInfo->adjustAngle_1($newFrame);
    }
    public function setFrameByDirection_1($direction) {
        $angle = $this->directionUtil->getFrameAngle_1($direction);
        $this->adjustFrameToAngle_1($angle);
    }
    public function setFrameToAngle_1($angle) {
        $this->adjustFrameToAngle_1($angle);
    }
    public function adjustFrameToAngle_1($angle) {
        $this->adjustFrame_1($angle->getValue_0());
    }
    public function adjustFrame_1($angle) {
        $this->setFrame_1($this->frameUtil->getFrameForAngle_2($angle, $this->angleInfo->getAngleIncrementInfo_0()->getAngleIncrement_0()));
    }
    public function getFrame_0() {
        return $this->circularIndexUtil->getIndex_0();
    }
    public function getSize_0() {
        return $this->circularIndexUtil->getSize_0();
    }
    public function getAngleInfoP_0() {
        return $this->angleInfo;
    }
    public function toString_0() {
        return (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1(parent::toString_0())->append_1('circularIndexUtil: ')->append_1($this->circularIndexUtil->toString_0())->append_1('angleInfo: ')->append_1($this->angleInfo->toString_0())->toString_0();
    }
}

\org\allbinary\animation\RotationAnimation::jclinit();

