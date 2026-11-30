<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer;

class LinePathAnimation extends \java\lang\Object_ {
    public static $jci_LinePathAnimation = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_LinePathAnimation) {
            return;
        }
        self::$jci_LinePathAnimation = true;
        self::$instance = (new \org\allbinary\game\layer\LinePathAnimation())->jinit_LinePathAnimation_0();
    }

    public function initFields_LinePathAnimation() {
        return $this;
    }

    public function jinit_LinePathAnimation_0() {
        $this->jinit_Object_0();
        $this->initFields_LinePathAnimation();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function paint_4($graphics, $point, $nextPoint, $tiledLayer) {
        $graphics->drawLine_4($nextPoint->getX_0(), $nextPoint->getY_0(), $point->getX_0(), $point->getY_0());
    }
}

\org\allbinary\game\layer\LinePathAnimation::jclinit();

