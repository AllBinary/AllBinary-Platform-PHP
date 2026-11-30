<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\vector;

class RectangleAnimation extends \org\allbinary\animation\Animation implements \org\allbinary\graphics\color\ColorCompositeInterface {
    public $width = 0;
    public $height = 0;
    public static $jci_RectangleAnimation = false;

    public static function jclinit() {
        if (self::$jci_RectangleAnimation) {
            return;
        }
        self::$jci_RectangleAnimation = true;
    }

    public function initFields_RectangleAnimation() {
        return $this;
    }
    public function jinit_RectangleAnimation_3($width, $height, $basicColor) {
        $this->jinit_Animation_0();
        $this->initFields_RectangleAnimation();
        $this->width = $width;
        $this->height = $height;
        $this->setBasicColorP_1($basicColor);
        return $this;
    }
    public function nextFrame_0() {
    }
    public function paintXY_3($graphics, $x, $y) {
        $this->basicSetColorUtil->setBasicColorP3_3($graphics, $this->getBasicColorP_0(), $this->getColor_0());
        $graphics->drawRect_4($x, $y, $this->width, $this->height);
    }
    public function setWidth_1($width) {
        $this->width = $width;
    }
    public function setHeight_1($height) {
        $this->height = $height;
    }
    public function getBasicColorP_0() {
        return parent::getBasicColorP_0();
    }
    public function setBasicColorP_1($basicColor) {
        parent::setBasicColorP_1($basicColor);
    }
}

\org\allbinary\animation\vector\RectangleAnimation::jclinit();

