<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation;

class AdjustedVectorAnimation extends \org\allbinary\animation\VectorAnimation {
    public $dx = 0;
    public $dy = 0;
    public static $jci_AdjustedVectorAnimation = false;

    public static function jclinit() {
        if (self::$jci_AdjustedVectorAnimation) {
            return;
        }
        self::$jci_AdjustedVectorAnimation = true;
    }

    public function initFields_AdjustedVectorAnimation() {
        return $this;
    }
    public function jinit_AdjustedVectorAnimation_5($currentPoints, $basicColor, $dx, $dy, $animationBehavior) {
        $this->jinit_VectorAnimation_3($currentPoints, $basicColor, $animationBehavior);
        $this->initFields_AdjustedVectorAnimation();
        $this->dx = $dx;
        $this->dy = $dy;
        return $this;
    }
    public function paintXY_3($graphics, $x, $y) {
        parent::paintXY_3($graphics, \JR::i32($x + $this->dx), \JR::i32($y + $this->dy));
    }
}

\org\allbinary\animation\AdjustedVectorAnimation::jclinit();

