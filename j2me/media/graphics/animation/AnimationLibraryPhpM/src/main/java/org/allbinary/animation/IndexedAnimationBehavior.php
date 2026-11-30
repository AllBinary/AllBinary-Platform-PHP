<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation;

class IndexedAnimationBehavior extends \org\allbinary\animation\AnimationBehavior {
    public $frameDelayTime = 0;
    public $loopTotal = 0;
    public $elapsedTime = 0;
    public $loopIndex = 0;
    public static $jci_IndexedAnimationBehavior = false;

    public static function jclinit() {
        if (self::$jci_IndexedAnimationBehavior) {
            return;
        }
        self::$jci_IndexedAnimationBehavior = true;
    }

    public function initFields_IndexedAnimationBehavior() {
        return $this;
    }
    public function jinit_IndexedAnimationBehavior_2($loopTotal, $frameDelayTime) {
        $this->jinit_AnimationBehavior_0();
        $this->initFields_IndexedAnimationBehavior();
        $this->loopTotal = $loopTotal;
        $this->frameDelayTime = $frameDelayTime;
        return $this;
    }
    public function reset_0() {
        $this->loopIndex = 0;
    }
}

\org\allbinary\animation\IndexedAnimationBehavior::jclinit();

