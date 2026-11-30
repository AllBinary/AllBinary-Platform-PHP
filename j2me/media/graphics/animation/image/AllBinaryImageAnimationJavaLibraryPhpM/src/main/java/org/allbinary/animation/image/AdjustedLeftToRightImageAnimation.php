<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\image;

class AdjustedLeftToRightImageAnimation extends \org\allbinary\animation\image\LeftToRightImageAnimation {
    public $dx = 0;
    public $dy = 0;
    public static $jci_AdjustedLeftToRightImageAnimation = false;

    public static function jclinit() {
        if (self::$jci_AdjustedLeftToRightImageAnimation) {
            return;
        }
        self::$jci_AdjustedLeftToRightImageAnimation = true;
    }

    public function initFields_AdjustedLeftToRightImageAnimation() {
        return $this;
    }
    public function jinit_AdjustedLeftToRightImageAnimation_5($image, $sequenceArray, $dx, $dy, $animationBehavior) {
        $this->jinit_LeftToRightImageAnimation_3($image, $sequenceArray, $animationBehavior);
        $this->initFields_AdjustedLeftToRightImageAnimation();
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

\org\allbinary\animation\image\AdjustedLeftToRightImageAnimation::jclinit();

