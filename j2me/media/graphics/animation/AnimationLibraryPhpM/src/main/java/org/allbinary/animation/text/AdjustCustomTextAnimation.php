<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\text;

class AdjustCustomTextAnimation extends \org\allbinary\animation\text\CustomTextAnimation {
    public $dx = 0;
    public $dy = 0;
    public static $jci_AdjustCustomTextAnimation = false;

    public static function jclinit() {
        if (self::$jci_AdjustCustomTextAnimation) {
            return;
        }
        self::$jci_AdjustCustomTextAnimation = true;
    }

    public function initFields_AdjustCustomTextAnimation() {
        return $this;
    }
    public function jinit_AdjustCustomTextAnimation_5($text, $fontSize, $dx, $dy, $animationBehavior) {
        $this->jinit_CustomTextAnimation_3($text, $fontSize, $animationBehavior);
        $this->initFields_AdjustCustomTextAnimation();
        $this->dx = $dx;
        $this->dy = $dy;
        return $this;
    }
    public function getDx_0() {
        return $this->dx;
    }
    public function setDx_1($dx) {
        $this->dx = $dx;
    }
    public function getDy_0() {
        return $this->dy;
    }
    public function setDy_1($dy) {
        $this->dy = $dy;
    }
    public function paintXY_3($graphics, $x, $y) {
        parent::paintXY_3($graphics, \JR::i32($x + $this->dx), \JR::i32($y + $this->dy));
    }
}

\org\allbinary\animation\text\AdjustCustomTextAnimation::jclinit();

