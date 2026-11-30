<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\image;

class AdjustedImageArrayRotationAnimation extends \org\allbinary\animation\image\ImageArrayRotationAnimation {
    public $dx = 0;
    public $dy = 0;
    public static $jci_AdjustedImageArrayRotationAnimation = false;

    public static function jclinit() {
        if (self::$jci_AdjustedImageArrayRotationAnimation) {
            return;
        }
        self::$jci_AdjustedImageArrayRotationAnimation = true;
    }

    public function initFields_AdjustedImageArrayRotationAnimation() {
        return $this;
    }
    public static function createAdjustedImageArrayRotationAnimationInfo_2($anyType, $animationBehavior) {
        $imageRotationAnimationInfo = $anyType;
        return (new \org\allbinary\animation\image\AdjustedImageArrayRotationAnimation())->jinit_AdjustedImageArrayRotationAnimation_6($imageRotationAnimationInfo->getImageArray_0(), $imageRotationAnimationInfo->getAngleInfoP_0(), $imageRotationAnimationInfo->getTotalAngle_0(), $imageRotationAnimationInfo->getDx_0(), $imageRotationAnimationInfo->getDy_0(), $animationBehavior);
    }
    public static function createAnimation_4($imageArray, $angleInfo, $totalAngle, $animationBehavior) {
        return (new \org\allbinary\animation\image\AdjustedImageArrayRotationAnimation())->jinit_AdjustedImageArrayRotationAnimation_6($imageArray, $angleInfo, $totalAngle, \JR::i32(-(\JR::shr($imageArray[0]->getWidth_0(), 2))), \JR::i32(-(\JR::shr($imageArray[0]->getHeight_0(), 2))), $animationBehavior);
    }
    public function jinit_AdjustedImageArrayRotationAnimation_6($imageArray, $angleInfo, $totalAngle, $dx, $dy, $animationBehavior) {
        $this->jinit_ImageArrayRotationAnimation_4($imageArray, $angleInfo, $totalAngle, $animationBehavior);
        $this->initFields_AdjustedImageArrayRotationAnimation();
        $this->init_2($dx, $dy);
        return $this;
    }
    public function init_2($dx, $dy) {
        $this->setDx_1($dx);
        $this->setDy_1($dy);
    }
    public function paintXY_3($graphics, $x, $y) {
        parent::paintXY_3($graphics, \JR::i32($x + $this->dx), \JR::i32($y + $this->dy));
    }
    public function setDx_1($dx) {
        $this->dx = $dx;
    }
    public function getDx_0() {
        return $this->dx;
    }
    public function setDy_1($dy) {
        $this->dy = $dy;
    }
    public function getDy_0() {
        return $this->dy;
    }
}

\org\allbinary\animation\image\AdjustedImageArrayRotationAnimation::jclinit();

