<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation;

class Animation extends \java\lang\Object_ implements \org\allbinary\animation\AnimationInterface, \org\allbinary\image\opengles\OpenGLSurfaceChangedInterface {
    public $basicSetColorUtil = null;
    public $basicColor = null;
    public $colorP = 0;
    public $changeBasicColorP = null;
    public $changeColorP = 0;
    public $alphaP = 0;
    public static $jci_Animation = false;

    public static function jclinit() {
        if (self::$jci_Animation) {
            return;
        }
        self::$jci_Animation = true;
    }

    public function initFields_Animation() {
        $this->basicSetColorUtil = \org\allbinary\graphics\color\BasicColorSetUtil::getInstance_0();
        $this->basicColor = \org\allbinary\graphics\color\BasicColorFactory::getInstance_0()->WHITE;
        $this->changeBasicColorP = \org\allbinary\graphics\color\BasicColorFactory::getInstance_0()->NULL_COLOR;
        return $this;
    }
    public function jinit_Animation_0() {
        $this->jinit_Object_0();
        $this->initFields_Animation();
        return $this;
    }
    public function setAlpha_1($alpha) {
        $this->alphaP = $alpha;
    }
    public function nextFrame_0() {
    }
    public function paintXY_3($graphics, $x, $y) {
        $this->basicSetColorUtil->setBasicColorP3_3($graphics, $this->getBasicColorP_0(), $this->getColor_0());
    }
    public function paintThreedXYZ_4($graphics, $x, $y, $z) {
    }
    public function isThreed_0() {
        return false;
    }
    public function getBasicColorP_0() {
        return $this->basicColor;
    }
    public function setBasicColorP_1($basicColor) {
        $this->basicColor = $basicColor;
        $this->colorP = $this->basicColor->intValue_0();
    }
    public function setBackgroundBasicColorP_1($basicColor) {
    }
    public function getChangeBasicColor_0() {
        return $this->changeBasicColorP;
    }
    public function changeBasicColor_1($basicColor) {
        $this->changeBasicColorP = $basicColor;
        $this->changeColorP = $this->changeBasicColorP->intValue_0();
    }
    public function getChangeColor_0() {
        return $this->changeColorP;
    }
    public function getColor_0() {
        return $this->colorP;
    }
    public function setScale_2($scaleX, $scaleY) {
    }
    public function setMaxScale_2($maxScaleX, $maxScaleY) {
    }
    public function set_1($gl) {
    }
    public function setDx_1($dx) {
    }
    public function getDx_0() {
        return 0;
    }
    public function setDy_1($dy) {
    }
    public function getDy_0() {
        return 0;
    }
}

\org\allbinary\animation\Animation::jclinit();

