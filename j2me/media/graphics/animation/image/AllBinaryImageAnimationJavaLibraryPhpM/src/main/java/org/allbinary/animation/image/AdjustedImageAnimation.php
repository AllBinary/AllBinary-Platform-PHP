<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\image;

class AdjustedImageAnimation extends \org\allbinary\animation\image\ImageAnimation {
    public $dx = 0;
    public $dy = 0;
    public static $jci_AdjustedImageAnimation = false;

    public static function jclinit() {
        if (self::$jci_AdjustedImageAnimation) {
            return;
        }
        self::$jci_AdjustedImageAnimation = true;
    }

    public function initFields_AdjustedImageAnimation() {
        return $this;
    }
    public function jinit_AdjustedImageAnimation_4($image, $dx, $dy, $animationBehavior) {
        $this->jinit_ImageAnimation_2($image, $animationBehavior);
        $this->initFields_AdjustedImageAnimation();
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

\org\allbinary\animation\image\AdjustedImageAnimation::jclinit();

