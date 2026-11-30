<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\image\sprite;

class AllBinarySpriteRotationAnimation extends \org\allbinary\animation\image\sprite\HackRotationSpriteIndexedAnimation {
    public static $jci_AllBinarySpriteRotationAnimation = false;

    public static function jclinit() {
        if (self::$jci_AllBinarySpriteRotationAnimation) {
            return;
        }
        self::$jci_AllBinarySpriteRotationAnimation = true;
    }

    public function initFields_AllBinarySpriteRotationAnimation() {
        return $this;
    }
    public function jinit_AllBinarySpriteRotationAnimation_3($sprite, $image, $animationBehavior) {
        $this->jinit_HackRotationSpriteIndexedAnimation_4($sprite, $image, \org\allbinary\math\AngleInfo::getInstance_1(\JR::i16((\JR::idiv(\org\allbinary\math\AngleFactory::getInstance_0()->TOTAL_ANGLE, $sprite->getRawFrameCount_0())))), $animationBehavior);
        $this->initFields_AllBinarySpriteRotationAnimation();
        $this->angleInfo->adjustAngle_1($this->sprite->getFrame_0());
        return $this;
    }
    public function nextRotation_0() {
        $this->sprite->nextFrame_0();
        $this->angleInfo->adjustAngle_1($this->sprite->getFrame_0());
    }
    public function previousRotation_0() {
        $this->sprite->prevFrame_0();
        $this->angleInfo->adjustAngle_1($this->sprite->getFrame_0());
    }
    public function setFrameByDirection_1($direction) {
        $angle = $this->directionUtil->getFrameAngle_1($direction);
        $this->adjustFrameToAngle_1($angle);
    }
    public function setFrameToAngle_1($angle) {
        $this->adjustFrameToAngle_1($angle);
    }
    public function setFrame_1($index) {
        $this->sprite->setFrame_1($index);
        $this->angleInfo->adjustAngle_1($this->getFrame_0());
    }
    public function adjustFrameToAngle_1($angle) {
        $this->adjustFrame_1($angle->getValue_0());
    }
    public function adjustFrame_1($angle) {
        $this->setFrame_1($this->frameUtil->getFrameForAngle_2($angle, $this->angleInfo->getAngleIncrementInfo_0()->getAngleIncrement_0()));
    }
}

\org\allbinary\animation\image\sprite\AllBinarySpriteRotationAnimation::jclinit();

