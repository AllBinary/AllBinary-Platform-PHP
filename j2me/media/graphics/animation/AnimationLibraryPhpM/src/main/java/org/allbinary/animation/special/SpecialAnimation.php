<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\special;

class SpecialAnimation extends \org\allbinary\animation\IndexedAnimation implements \org\allbinary\animation\special\SpecialAnimationInterface {
    public static $jci_SpecialAnimation = false;
    public static $NULL_SPECIAL_ANIMATION = null;

    public static function jclinit() {
        if (self::$jci_SpecialAnimation) {
            return;
        }
        self::$jci_SpecialAnimation = true;
        self::$NULL_SPECIAL_ANIMATION = (new \org\allbinary\animation\special\SpecialAnimation())->jinit_SpecialAnimation_1((new \org\allbinary\animation\IndexedAnimationBehavior())->jinit_IndexedAnimationBehavior_2(1, 250));
    }

    public function initFields_SpecialAnimation() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$NULL_SPECIAL_ANIMATION;
    }
    public function jinit_SpecialAnimation_1($animationBehavior) {
        $this->jinit_IndexedAnimation_1($animationBehavior);
        $this->initFields_SpecialAnimation();
        return $this;
    }
    public function nextFrame_0() {
        $indexedAnimationBehavior = ($this->animationBehaviorP);
        $indexedAnimationBehavior->loopIndex = \JR::i32($indexedAnimationBehavior->loopIndex + 1);
    }
    public function setLastFrame_0() {
    }
    public function isComplete_0() {
        return false;
    }
    public function open_0() {
    }
    public function close_0() {
    }
    public function process_0() {
    }
}

\org\allbinary\animation\special\SpecialAnimation::jclinit();

