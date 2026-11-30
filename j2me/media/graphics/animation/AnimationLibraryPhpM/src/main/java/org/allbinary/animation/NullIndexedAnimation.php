<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation;

class NullIndexedAnimation extends \org\allbinary\animation\IndexedAnimation {
    public static $jci_NullIndexedAnimation = false;

    public static function jclinit() {
        if (self::$jci_NullIndexedAnimation) {
            return;
        }
        self::$jci_NullIndexedAnimation = true;
    }

    public function initFields_NullIndexedAnimation() {
        return $this;
    }
    public function jinit_NullIndexedAnimation_1($animationBehavior) {
        $this->jinit_IndexedAnimation_1($animationBehavior);
        $this->initFields_NullIndexedAnimation();
        return $this;
    }
    public function getAnimationSize_0() {
        return 0;
    }
}

\org\allbinary\animation\NullIndexedAnimation::jclinit();

