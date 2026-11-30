<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\image\sprite;

class HackRotationSpriteIndexedAnimation extends \org\allbinary\animation\RotationAnimation {
    public $sprite = null;
    public $image = null;
    public static $jci_HackRotationSpriteIndexedAnimation = false;

    public static function jclinit() {
        if (self::$jci_HackRotationSpriteIndexedAnimation) {
            return;
        }
        self::$jci_HackRotationSpriteIndexedAnimation = true;
    }

    public function initFields_HackRotationSpriteIndexedAnimation() {
        return $this;
    }
    public function jinit_HackRotationSpriteIndexedAnimation_4($sprite, $image, $angleInfo, $animationBehavior) {
        $this->jinit_RotationAnimation_3($angleInfo, \org\allbinary\util\CircularIndexUtil::createInstance_1(\JR::idiv(360, $angleInfo->getAngleIncrementInfo_0()->getAngleIncrement_0())), $animationBehavior);
        $this->initFields_HackRotationSpriteIndexedAnimation();
        $this->sprite = $sprite;
        $this->image = $image;
        return $this;
    }
    public function getAnimationSize_0() {
        return $this->getSize_0();
    }
    public function paintFrame_4($g, $frame, $x, $y) {
        $this->setFrame_1($frame);
        $this->paintXY_3($g, $x, $y);
    }
    public function paintXY_3($g, $x, $y) {
        $this->sprite->setPosition_2($x, $y);
        $this->paint_1($g);
    }
    public function paint_1($g) {
        $this->sprite->paint_1($g);
    }
    public function nextRotation_0() {
        $this->sprite->nextFrame_0();
    }
    public function previousRotation_0() {
        $this->sprite->prevFrame_0();
    }
    public function getSize_0() {
        return $this->sprite->getRawFrameCount_0();
    }
    public function setFrame_1($frame) {
        $this->sprite->setFrame_1($frame);
    }
    public function getFrame_0() {
        return $this->sprite->getFrame_0();
    }
    public function setSequence_1($sequence) {
    }
    public function getSequence_0() {
        return \org\allbinary\logic\math\PrimitiveIntUtil::getArrayInstance_0();
    }
}

\org\allbinary\animation\image\sprite\HackRotationSpriteIndexedAnimation::jclinit();

