<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\vector;

class CircleAnimation extends \org\allbinary\animation\Animation implements \org\allbinary\graphics\color\ColorCompositeInterface {
    public $TOTAL_ANGLE = 0;
    public $width = 0;
    public $height = 0;
    public static $jci_CircleAnimation = false;

    public static function jclinit() {
        if (self::$jci_CircleAnimation) {
            return;
        }
        self::$jci_CircleAnimation = true;
    }

    public function initFields_CircleAnimation() {
        $this->TOTAL_ANGLE = \JR::d2i(\org\allbinary\math\AngleFactory::getInstance_0()->TOTAL_ANGLE);
        return $this;
    }
    public function jinit_CircleAnimation_3($width, $height, $basicColor) {
        $this->jinit_Animation_0();
        $this->initFields_CircleAnimation();
        $this->width = $width;
        $this->height = $height;
        $this->setBasicColorP_1($basicColor);
        return $this;
    }
    public function nextFrame_0() {
    }
    public function paintXY_3($graphics, $x, $y) {
        $this->basicSetColorUtil->setBasicColorP3_3($graphics, $this->getBasicColorP_0(), $this->getColor_0());
        $graphics->drawArc_6($x, $y, $this->width, $this->height, 0, $this->TOTAL_ANGLE);
    }
    public function getBasicColorP_0() {
        return parent::getBasicColorP_0();
    }
    public function setBasicColorP_1($basicColor) {
        parent::setBasicColorP_1($basicColor);
    }
}

\org\allbinary\animation\vector\CircleAnimation::jclinit();

