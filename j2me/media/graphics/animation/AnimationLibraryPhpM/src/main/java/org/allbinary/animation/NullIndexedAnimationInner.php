<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation;

class NullIndexedAnimationInner extends \org\allbinary\animation\NullIndexedAnimation {
    public static $jci_NullIndexedAnimationInner = false;

    public static function jclinit() {
        if (self::$jci_NullIndexedAnimationInner) {
            return;
        }
        self::$jci_NullIndexedAnimationInner = true;
    }

    public function initFields_NullIndexedAnimationInner() {
        return $this;
    }
    public function jinit_NullIndexedAnimationInner_0() {
        $this->jinit_NullIndexedAnimation_1((new \org\allbinary\animation\IndexedAnimationBehavior())->jinit_IndexedAnimationBehavior_2(1, 250));
        $this->initFields_NullIndexedAnimationInner();
        return $this;
    }
    public function paintXY_3($graphics, $x, $y) {
    }
}

\org\allbinary\animation\NullIndexedAnimationInner::jclinit();

