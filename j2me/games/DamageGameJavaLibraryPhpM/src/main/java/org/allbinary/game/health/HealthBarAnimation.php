<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\health;

class HealthBarAnimation extends \org\allbinary\animation\Animation {
    public $basicColorFactory = null;
    public $x2 = 0;
    public $thickness = 0;
    public $location = 0;
    public $allbinaryLayer = null;
    public static $jci_HealthBarAnimation = false;

    public static function jclinit() {
        if (self::$jci_HealthBarAnimation) {
            return;
        }
        self::$jci_HealthBarAnimation = true;
    }

    public function initFields_HealthBarAnimation() {
        $this->basicColorFactory = \org\allbinary\graphics\color\BasicColorFactory::getInstance_0();
        return $this;
    }
    public function jinit_HealthBarAnimation_2($layerInterface, $location) {
        $this->jinit_Animation_0();
        $this->initFields_HealthBarAnimation();
        $this->allbinaryLayer = $layerInterface;
        $this->location = $location;
        $basicHudFactory = \org\allbinary\game\graphics\hud\BasicHudFactory::getInstance_0();
        if ((($this->location != $basicHudFactory->TOPLEFT) && ($this->location != $basicHudFactory->BOTTOMLEFT))) {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Location Not Valid'));
        }
        if (($layerInterface->getWidth_0() > 40)) {
            $this->thickness = 3;
        } else if (($layerInterface->getWidth_0() > 20)) {
            $this->thickness = 2;
        } else {
            $this->thickness = 1;
        }
        return $this;
    }
    public function onHealthChange_1($newX2) {
        $this->x2 = $newX2;
        $quarter = (\JR::shr($this->allbinaryLayer->getWidth_0(), 2));
        if (($this->x2 > \JR::i32($quarter * 3))) {
            $this->basicColor = $this->basicColorFactory->GREEN;
            $this->colorP = \JV::intValue_0($this->basicColor);
        } else if (($this->x2 > \JR::i32($quarter * 2))) {
            $this->basicColor = $this->basicColorFactory->YELLOW;
            $this->colorP = \JV::intValue_0($this->basicColor);
        } else if (($this->x2 > $quarter)) {
            $this->basicColor = $this->basicColorFactory->ORANGE;
            $this->colorP = \JV::intValue_0($this->basicColor);
        } else {
            $this->basicColor = $this->basicColorFactory->RED;
            $this->colorP = \JV::intValue_0($this->basicColor);
        }
    }
    public function getY_0() {
        $basicHudFactory = \org\allbinary\game\graphics\hud\BasicHudFactory::getInstance_0();
        if (($this->location == $basicHudFactory->TOPLEFT)) {
            return \JR::arith('MINUS', $this->allbinaryLayer->getViewPosition_0()->getY_0(), 4);
        } else if (($this->location == $basicHudFactory->BOTTOMLEFT)) {
            return \JR::i32($this->allbinaryLayer->getViewPosition_0()->getY2_0() + 4);
        }
        return -1;
    }
}

\org\allbinary\game\health\HealthBarAnimation::jclinit();

