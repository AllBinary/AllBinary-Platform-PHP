<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\vector;

class RectangleFilledAdjustedAnimation extends \org\allbinary\animation\vector\RectangleFilledAnimation implements \org\allbinary\graphics\color\ColorCompositeInterface {
    public $offsetX = 0;
    public $offsetY = 0;
    public static $jci_RectangleFilledAdjustedAnimation = false;

    public static function jclinit() {
        if (self::$jci_RectangleFilledAdjustedAnimation) {
            return;
        }
        self::$jci_RectangleFilledAdjustedAnimation = true;
    }

    public function initFields_RectangleFilledAdjustedAnimation() {
        return $this;
    }
    public function jinit_RectangleFilledAdjustedAnimation_5($width, $height, $offsetX, $offsetY, $basicColor) {
        $this->jinit_RectangleFilledAnimation_3($width, $height, $basicColor);
        $this->initFields_RectangleFilledAdjustedAnimation();
        $this->offsetX = $offsetX;
        $this->offsetY = $offsetY;
        $this->setBasicColorP_1($basicColor);
        return $this;
    }
    public function nextFrame_0() {
    }
    public function paintXY_3($graphics, $x, $y) {
        $this->basicSetColorUtil->setBasicColorP3_3($graphics, $this->getBasicColorP_0(), $this->getColor_0());
        parent::paintXY_3($graphics, \JR::i32($x + $this->offsetX), \JR::i32($y + $this->offsetY));
    }
    public function setOffsetX_1($offsetX) {
        $this->offsetX = $offsetX;
    }
    public function setOffsetY_1($offsetY) {
        $this->offsetY = $offsetY;
    }
    public function getBasicColorP_0() {
        return parent::getBasicColorP_0();
    }
    public function setBasicColorP_1($basicColor) {
        parent::setBasicColorP_1($basicColor);
    }
}

\org\allbinary\animation\vector\RectangleFilledAdjustedAnimation::jclinit();

