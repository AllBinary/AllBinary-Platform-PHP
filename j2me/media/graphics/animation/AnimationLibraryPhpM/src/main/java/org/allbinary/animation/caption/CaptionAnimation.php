<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\caption;

class CaptionAnimation extends \org\allbinary\animation\Animation {
    public $animationInterface = null;
    public $overlayAnimationInterface = null;
    public $captionDx = 0;
    public $captionDy = 0;
    public $dx = 0;
    public $dy = 0;
    public static $jci_CaptionAnimation = false;

    public static function jclinit() {
        if (self::$jci_CaptionAnimation) {
            return;
        }
        self::$jci_CaptionAnimation = true;
    }

    public function initFields_CaptionAnimation() {
        return $this;
    }
    public function jinit_CaptionAnimation_6($animationInterface, $overlayAnimationInterface, $captionDx, $captionDy, $dx, $dy) {
        $this->jinit_Animation_0();
        $this->initFields_CaptionAnimation();
        $this->animationInterface = $animationInterface;
        $this->overlayAnimationInterface = $overlayAnimationInterface;
        $this->captionDx = $captionDx;
        $this->captionDy = $captionDy;
        $this->dx = $dx;
        $this->dy = $dy;
        return $this;
    }
    public function nextFrame_0() {
    }
    public function paintXY_3($graphics, $x, $y) {
        $this->animationInterface->paintXY_3($graphics, \JR::i32($x + $this->captionDx), \JR::i32($y + $this->captionDy));
        $this->overlayAnimationInterface->paintXY_3($graphics, \JR::i32(\JR::i32($x + $this->captionDx) + $this->dx), \JR::i32(\JR::i32($y + $this->captionDy) + $this->dy));
    }
    public function paintThreedXYZ_4($graphics, $x, $y, $z) {
        $this->animationInterface->paintThreedXYZ_4($graphics, \JR::i32($x + $this->captionDx), \JR::i32($y + $this->captionDy), $z);
        $this->overlayAnimationInterface->paintThreedXYZ_4($graphics, \JR::i32(\JR::i32($x + $this->captionDx) + $this->dx), \JR::i32(\JR::i32($y + $this->captionDy) + $this->dy), $z);
    }
}

\org\allbinary\animation\caption\CaptionAnimation::jclinit();

