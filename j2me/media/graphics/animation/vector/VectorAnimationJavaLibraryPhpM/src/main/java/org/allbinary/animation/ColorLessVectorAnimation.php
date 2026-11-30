<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation;

class ColorLessVectorAnimation extends \org\allbinary\animation\VectorAnimation {
    public static $jci_ColorLessVectorAnimation = false;

    public static function jclinit() {
        if (self::$jci_ColorLessVectorAnimation) {
            return;
        }
        self::$jci_ColorLessVectorAnimation = true;
    }

    public function initFields_ColorLessVectorAnimation() {
        return $this;
    }
    public function jinit_ColorLessVectorAnimation_2($currentPoints, $animationBehavior) {
        $this->jinit_VectorAnimation_3($currentPoints, \org\allbinary\graphics\color\BasicColorFactory::getInstance_0()->WHITE, $animationBehavior);
        $this->initFields_ColorLessVectorAnimation();
        return $this;
    }
    public function paintXY_3($graphics, $x, $y) {
        $this->paintVectors_3($graphics, $x, $y);
    }
}

\org\allbinary\animation\ColorLessVectorAnimation::jclinit();

