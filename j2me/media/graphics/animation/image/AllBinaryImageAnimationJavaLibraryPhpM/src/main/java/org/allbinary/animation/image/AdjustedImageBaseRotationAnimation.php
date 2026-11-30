<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\image;

class AdjustedImageBaseRotationAnimation extends \org\allbinary\animation\image\ImageBaseRotationAnimation {
    public $dx = 0;
    public $dy = 0;
    public static $jci_AdjustedImageBaseRotationAnimation = false;

    public static function jclinit() {
        if (self::$jci_AdjustedImageBaseRotationAnimation) {
            return;
        }
        self::$jci_AdjustedImageBaseRotationAnimation = true;
    }

    public function initFields_AdjustedImageBaseRotationAnimation() {
        return $this;
    }
    public function jinit_AdjustedImageBaseRotationAnimation_6($image, $angleInfo, $totalAngle, $dx, $dy, $animationBehavior) {
        $this->jinit_ImageBaseRotationAnimation_4($image, $angleInfo, $totalAngle, $animationBehavior);
        $this->initFields_AdjustedImageBaseRotationAnimation();
        $this->init_2($dx, $dy);
        return $this;
    }
    public function init_2($dx, $dy) {
        $this->dx = $dx;
        $this->dy = $dy;
    }
    public function paintXY_3($graphics, $x, $y) {
        parent::paintXY_3($graphics, \JR::i32($x + $this->dx), \JR::i32($y + $this->dy));
    }
}

\org\allbinary\animation\image\AdjustedImageBaseRotationAnimation::jclinit();

