<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\health;

class HealthBarTwodAnimation extends \org\allbinary\game\health\HealthBarAnimation {
    public static $jci_HealthBarTwodAnimation = false;

    public static function jclinit() {
        if (self::$jci_HealthBarTwodAnimation) {
            return;
        }
        self::$jci_HealthBarTwodAnimation = true;
    }

    public function initFields_HealthBarTwodAnimation() {
        return $this;
    }
    public function jinit_HealthBarTwodAnimation_2($layerInterface, $location) {
        $this->jinit_HealthBarAnimation_2($layerInterface, $location);
        $this->initFields_HealthBarTwodAnimation();
        return $this;
    }
    public function paintXY_3($graphics, $x, $y) {
        $ax = $this->allbinaryLayer->getViewPosition_0()->getX_0();
        $this->basicSetColorUtil->setBasicColorP3_3($graphics, $this->basicColor, $this->colorP);
        $graphics->fillRect_4($ax, \JR::i32($this->getY_0() - 1), $this->x2, $this->thickness);
    }
}

\org\allbinary\game\health\HealthBarTwodAnimation::jclinit();

