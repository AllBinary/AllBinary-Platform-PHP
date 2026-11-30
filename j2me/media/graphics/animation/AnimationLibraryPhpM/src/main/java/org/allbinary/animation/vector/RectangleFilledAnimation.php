<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\vector;

class RectangleFilledAnimation extends \org\allbinary\animation\Animation implements \org\allbinary\graphics\color\ColorCompositeInterface {
    public $widthP = 0;
    public $heightP = 0;
    public static $jci_RectangleFilledAnimation = false;

    public static function jclinit() {
        if (self::$jci_RectangleFilledAnimation) {
            return;
        }
        self::$jci_RectangleFilledAnimation = true;
    }

    public function initFields_RectangleFilledAnimation() {
        return $this;
    }
    public function jinit_RectangleFilledAnimation_3($width, $height, $basicColor) {
        $this->jinit_Animation_0();
        $this->initFields_RectangleFilledAnimation();
        $this->widthP = $width;
        $this->heightP = $height;
        $this->setBasicColorP_1($basicColor);
        return $this;
    }
    public function nextFrame_0() {
    }
    public function paintXY_3($graphics, $x, $y) {
        $this->basicSetColorUtil->setBasicColorP3_3($graphics, $this->getBasicColorP_0(), $this->getColor_0());
        $graphics->fillRect_4($x, $y, $this->widthP, $this->heightP);
    }
    public function setWidth_1($width) {
        $this->widthP = $width;
    }
    public function setHeight_1($height) {
        $this->heightP = $height;
    }
    public function getBasicColorP_0() {
        return parent::getBasicColorP_0();
    }
    public function setBasicColorP_1($basicColor) {
        parent::setBasicColorP_1($basicColor);
    }
}

\org\allbinary\animation\vector\RectangleFilledAnimation::jclinit();

