<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\vector;

class RectangleAdjustedAnimation extends \org\allbinary\animation\Animation implements \org\allbinary\graphics\color\ColorCompositeInterface {
    public $width = 0;
    public $height = 0;
    public $offsetX = 0;
    public $offsetY = 0;
    public static $jci_RectangleAdjustedAnimation = false;

    public static function jclinit() {
        if (self::$jci_RectangleAdjustedAnimation) {
            return;
        }
        self::$jci_RectangleAdjustedAnimation = true;
    }

    public function initFields_RectangleAdjustedAnimation() {
        return $this;
    }
    public function jinit_RectangleAdjustedAnimation_5($width, $height, $offsetX, $offsetY, $basicColor) {
        $this->jinit_Animation_0();
        $this->initFields_RectangleAdjustedAnimation();
        $this->width = $width;
        $this->height = $height;
        $this->offsetX = $offsetX;
        $this->offsetY = $offsetY;
        $this->setBasicColorP_1($basicColor);
        return $this;
    }
    public function nextFrame_0() {
    }
    public function paintXY_3($graphics, $x, $y) {
        $this->basicSetColorUtil->setBasicColorP3_3($graphics, $this->getBasicColorP_0(), $this->getColor_0());
        $graphics->drawRect_4(\JR::i32($x + $this->offsetX), \JR::i32($y + $this->offsetY), $this->width, $this->height);
    }
    public function setWidth_1($width) {
        $this->width = $width;
    }
    public function setHeight_1($height) {
        $this->height = $height;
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

\org\allbinary\animation\vector\RectangleAdjustedAnimation::jclinit();

