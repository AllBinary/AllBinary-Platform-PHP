<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\image;

class AllBinaryAdjustedJ2SEImageRotationAnimation extends \org\allbinary\animation\image\AllBinaryJ2SEImageRotationAnimation {
    public $dx = 0;
    public $dy = 0;
    public static $jci_AllBinaryAdjustedJ2SEImageRotationAnimation = false;

    public static function jclinit() {
        if (self::$jci_AllBinaryAdjustedJ2SEImageRotationAnimation) {
            return;
        }
        self::$jci_AllBinaryAdjustedJ2SEImageRotationAnimation = true;
    }

    public function initFields_AllBinaryAdjustedJ2SEImageRotationAnimation() {
        return $this;
    }
    public function jinit_AllBinaryAdjustedJ2SEImageRotationAnimation_7($originalImage, $image, $angleInfo, $totalAngle, $dx, $dy, $animationBehavior) {
        $this->jinit_AllBinaryJ2SEImageRotationAnimation_5($originalImage, $image, $angleInfo, $totalAngle, $animationBehavior);
        $this->initFields_AllBinaryAdjustedJ2SEImageRotationAnimation();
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

\org\allbinary\animation\image\AllBinaryAdjustedJ2SEImageRotationAnimation::jclinit();

