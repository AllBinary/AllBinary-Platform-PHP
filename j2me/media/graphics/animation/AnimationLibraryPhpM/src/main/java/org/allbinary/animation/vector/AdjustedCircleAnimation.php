<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\vector;

class AdjustedCircleAnimation extends \org\allbinary\animation\vector\CircleAnimation {
    public $xAdjustment = 0;
    public $yAdjustment = 0;
    public static $jci_AdjustedCircleAnimation = false;

    public static function jclinit() {
        if (self::$jci_AdjustedCircleAnimation) {
            return;
        }
        self::$jci_AdjustedCircleAnimation = true;
    }

    public function initFields_AdjustedCircleAnimation() {
        return $this;
    }
    public static function createAnimation_5($width, $height, $xAdjustment, $yAdjustment, $basicColor) {
        $adjustedCircleAnimation = (new \org\allbinary\animation\vector\AdjustedCircleAnimation())->jinit_AdjustedCircleAnimation_3($width, $height, $basicColor);
        $adjustedCircleAnimation->initXY_2($xAdjustment, $yAdjustment);
        return $adjustedCircleAnimation;
    }
    public static function createW_4($width, $height, $innerWidth, $basicColor) {
        $adjustedCircleAnimation = (new \org\allbinary\animation\vector\AdjustedCircleAnimation())->jinit_AdjustedCircleAnimation_3($width, $height, $basicColor);
        $adjustedCircleAnimation->init_1($innerWidth);
        return $adjustedCircleAnimation;
    }
    public function jinit_AdjustedCircleAnimation_3($width, $height, $basicColor) {
        $this->jinit_CircleAnimation_3($width, $height, $basicColor);
        $this->initFields_AdjustedCircleAnimation();
        return $this;
    }
    public function initXY_2($xAdjustment, $yAdjustment) {
        $this->xAdjustment = $xAdjustment;
        $this->yAdjustment = $yAdjustment;
    }
    public function init_1($innerWidth) {
        if (\org\allbinary\AndroidUtil::isAndroid_0()) {
            $widthPortion = (\JR::idiv((\JR::i32((\JR::idiv($innerWidth, 3)) * 10)), 7));
            $this->xAdjustment = (-(\JR::arith('MINUS', (\JR::shr($this->width, 1)), $widthPortion)));
            $this->yAdjustment = $this->xAdjustment;
        } else {
            $this->xAdjustment = (-(\JR::arith('MINUS', (\JR::shr($this->width, 1)), $innerWidth)));
            $this->yAdjustment = $this->xAdjustment;
        }
    }
    public function paintXY_3($graphics, $x, $y) {
        $this->basicSetColorUtil->setBasicColorP3_3($graphics, $this->getBasicColorP_0(), $this->getColor_0());
        $graphics->drawArc_6(\JR::i32($x + $this->xAdjustment), \JR::i32($y + $this->yAdjustment), $this->width, $this->height, 0, $this->TOTAL_ANGLE);
    }
}

\org\allbinary\animation\vector\AdjustedCircleAnimation::jclinit();

