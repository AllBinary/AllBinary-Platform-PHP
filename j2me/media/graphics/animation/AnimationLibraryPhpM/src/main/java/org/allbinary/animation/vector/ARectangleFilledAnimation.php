<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\vector;

class ARectangleFilledAnimation extends \org\allbinary\animation\vector\RectangleFilledAnimation {
    public $x = 0;
    public $y = 0;
    public static $jci_ARectangleFilledAnimation = false;

    public static function jclinit() {
        if (self::$jci_ARectangleFilledAnimation) {
            return;
        }
        self::$jci_ARectangleFilledAnimation = true;
    }

    public function initFields_ARectangleFilledAnimation() {
        return $this;
    }
    public function jinit_ARectangleFilledAnimation_0() {
        $this->jinit_RectangleFilledAnimation_3(0, 0, \org\allbinary\graphics\color\BasicColorFactory::getInstance_0()->BLACK);
        $this->initFields_ARectangleFilledAnimation();
        return $this;
    }
    public function nextFrame_0() {
    }
    public function paintXY_3($graphics, $unusedX, $unusedY) {
        parent::paintXY_3($graphics, $this->x, $this->y);
    }
}

\org\allbinary\animation\vector\ARectangleFilledAnimation::jclinit();

