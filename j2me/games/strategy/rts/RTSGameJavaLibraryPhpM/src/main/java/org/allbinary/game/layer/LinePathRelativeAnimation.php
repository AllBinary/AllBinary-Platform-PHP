<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer;

class LinePathRelativeAnimation extends \org\allbinary\game\layer\LinePathAnimation {
    public static $jci_LinePathRelativeAnimation = false;
    public static $instanceC = null;

    public static function jclinit() {
        if (self::$jci_LinePathRelativeAnimation) {
            return;
        }
        self::$jci_LinePathRelativeAnimation = true;
        self::$instanceC = (new \org\allbinary\game\layer\LinePathRelativeAnimation())->jinit_LinePathRelativeAnimation_0();
    }

    public function initFields_LinePathRelativeAnimation() {
        return $this;
    }

    public function jinit_LinePathRelativeAnimation_0() {
        $this->jinit_LinePathAnimation_0();
        $this->initFields_LinePathRelativeAnimation();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instanceC;
    }
    public function paint_4($graphics, $point, $nextPoint, $tiledLayer) {
        $graphics->drawLine_4(\JR::i32($nextPoint->getX_0() - $tiledLayer->getXP_0()), \JR::i32($nextPoint->getY_0() - $tiledLayer->getYP_0()), \JR::i32($point->getX_0() - $tiledLayer->getXP_0()), \JR::i32($point->getY_0() - $tiledLayer->getYP_0()));
    }
}

\org\allbinary\game\layer\LinePathRelativeAnimation::jclinit();

