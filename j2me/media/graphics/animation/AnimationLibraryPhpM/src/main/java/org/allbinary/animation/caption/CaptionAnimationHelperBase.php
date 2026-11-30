<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\caption;

class CaptionAnimationHelperBase extends \org\allbinary\animation\Animation {
    public static $jci_CaptionAnimationHelperBase = false;
    public static $INSTANCE = null;

    public static function jclinit() {
        if (self::$jci_CaptionAnimationHelperBase) {
            return;
        }
        self::$jci_CaptionAnimationHelperBase = true;
        self::$INSTANCE = (new \org\allbinary\animation\caption\CaptionAnimationHelperBase())->jinit_CaptionAnimationHelperBase_0();
    }

    public function initFields_CaptionAnimationHelperBase() {
        return $this;
    }

    public function jinit_CaptionAnimationHelperBase_0() {
        $this->jinit_Animation_0();
        $this->initFields_CaptionAnimationHelperBase();
        return $this;
    }
    public function isShowing_0() {
        return false;
    }
    public function tick_0() {
    }
    public function update_2($message, $basicColor) {
    }
    public function paintXY_3($graphics, $x, $y) {
    }
}

\org\allbinary\animation\caption\CaptionAnimationHelperBase::jclinit();

