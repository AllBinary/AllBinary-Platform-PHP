<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation;

class VectorRotationAnimation extends \org\allbinary\animation\VectorBaseRotationAnimation {
    public static $jci_VectorRotationAnimation = false;

    public static function jclinit() {
        if (self::$jci_VectorRotationAnimation) {
            return;
        }
        self::$jci_VectorRotationAnimation = true;
    }

    public function initFields_VectorRotationAnimation() {
        return $this;
    }
    public function jinit_VectorRotationAnimation_3($currentPoints, $basicColor, $animationBehavior) {
        $this->jinit_VectorBaseRotationAnimation_4(\org\allbinary\math\AngleInfo::getInstance_1(\JR::i16((\JR::idiv(\org\allbinary\math\AngleFactory::getInstance_0()->TOTAL_ANGLE, \count($currentPoints))))), $currentPoints, $basicColor, $animationBehavior);
        $this->initFields_VectorRotationAnimation();
        $this->angleInfo->adjustAngle_1($this->getFrame_0());
        return $this;
    }
    public function setFrameByDirection_1($direction) {
        $angle = $this->directionUtil->getFrameAngle_1($direction);
        $this->adjustFrameToAngle_1($angle);
    }
    public function setFrameToAngle_1($angle) {
        $this->adjustFrameToAngle_1($angle);
    }
    public function setFrame_1($index) {
        parent::setFrame_1($index);
        $this->angleInfo->adjustAngle_1($this->getFrame_0());
    }
    public function adjustFrame_1($newAngle) {
        $this->setFrame_1($this->frameUtil->getFrameForAngle_2($newAngle, $this->angleInfo->getAngleIncrementInfo_0()->getAngleIncrement_0()));
    }
    public function adjustFrameToAngle_1($newAngle) {
        $this->adjustFrame_1($newAngle->getValue_0());
    }
}

\org\allbinary\animation\VectorRotationAnimation::jclinit();

