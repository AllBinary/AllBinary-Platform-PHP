<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\image;

class AdjustedImageArrayAnimation extends \org\allbinary\animation\image\ImageArrayAnimation {
    public $dx = 0;
    public $dy = 0;
    public static $jci_AdjustedImageArrayAnimation = false;

    public static function jclinit() {
        if (self::$jci_AdjustedImageArrayAnimation) {
            return;
        }
        self::$jci_AdjustedImageArrayAnimation = true;
    }

    public function initFields_AdjustedImageArrayAnimation() {
        return $this;
    }
    public function jinit_AdjustedImageArrayAnimation_4($imageArray, $dx, $dy, $animationBehavior) {
        $this->jinit_ImageArrayAnimation_2($imageArray, $animationBehavior);
        $this->initFields_AdjustedImageArrayAnimation();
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

\org\allbinary\animation\image\AdjustedImageArrayAnimation::jclinit();

