<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\image;

class AdjustedRightToLeftImageAnimation extends \org\allbinary\animation\image\RightToLeftImageAnimation {
    public $dx = 0;
    public $dy = 0;
    public static $jci_AdjustedRightToLeftImageAnimation = false;

    public static function jclinit() {
        if (self::$jci_AdjustedRightToLeftImageAnimation) {
            return;
        }
        self::$jci_AdjustedRightToLeftImageAnimation = true;
    }

    public function initFields_AdjustedRightToLeftImageAnimation() {
        return $this;
    }
    public function jinit_AdjustedRightToLeftImageAnimation_4($image, $dx, $dy, $animationBehavior) {
        $this->jinit_RightToLeftImageAnimation_2($image, $animationBehavior);
        $this->initFields_AdjustedRightToLeftImageAnimation();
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

\org\allbinary\animation\image\AdjustedRightToLeftImageAnimation::jclinit();

