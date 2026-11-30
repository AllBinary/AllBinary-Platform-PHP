<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\image;

class AllBinaryAdjustedAndroidImageRotationAnimation extends \org\allbinary\animation\image\AllBinaryFlickerAndroidImageRotationAnimation {
    public $dx = 0;
    public $dy = 0;
    public static $jci_AllBinaryAdjustedAndroidImageRotationAnimation = false;

    public static function jclinit() {
        if (self::$jci_AllBinaryAdjustedAndroidImageRotationAnimation) {
            return;
        }
        self::$jci_AllBinaryAdjustedAndroidImageRotationAnimation = true;
    }

    public function initFields_AllBinaryAdjustedAndroidImageRotationAnimation() {
        return $this;
    }
    public function jinit_AllBinaryAdjustedAndroidImageRotationAnimation_7($originalImage, $image, $angleInfo, $totalAngle, $dx, $dy, $animationBehavior) {
        $this->jinit_AllBinaryFlickerAndroidImageRotationAnimation_5($originalImage, $image, $angleInfo, $totalAngle, $animationBehavior);
        $this->initFields_AllBinaryAdjustedAndroidImageRotationAnimation();
        $this->init_2($dx, $dy);
        return $this;
    }
    public function init_2($dx, $dy) {
        $this->dx = $dx;
        $this->dy = $dy;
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
    public function paintXY_3($graphics, $x, $y) {
        parent::paintXY_3($graphics, \JR::i32($x + $this->dx), \JR::i32($y + $this->dy));
    }
}

\org\allbinary\animation\image\AllBinaryAdjustedAndroidImageRotationAnimation::jclinit();

