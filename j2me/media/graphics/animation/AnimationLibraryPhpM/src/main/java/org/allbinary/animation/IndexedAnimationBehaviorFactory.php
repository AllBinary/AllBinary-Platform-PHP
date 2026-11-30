<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation;

class IndexedAnimationBehaviorFactory extends \org\allbinary\animation\AnimationBehaviorFactory {
    public $frameDelayTime = 0;
    public $loopTotal = 0;
    public static $jci_IndexedAnimationBehaviorFactory = false;

    public static function jclinit() {
        if (self::$jci_IndexedAnimationBehaviorFactory) {
            return;
        }
        self::$jci_IndexedAnimationBehaviorFactory = true;
    }

    public function initFields_IndexedAnimationBehaviorFactory() {
        return $this;
    }
    public function jinit_IndexedAnimationBehaviorFactory_2($loopTotal, $frameDelayTime) {
        $this->jinit_AnimationBehaviorFactory_0();
        $this->initFields_IndexedAnimationBehaviorFactory();
        $this->loopTotal = $loopTotal;
        $this->frameDelayTime = $frameDelayTime;
        return $this;
    }
    public function getOrCreateInstance_0() {
        return (new \org\allbinary\animation\IndexedAnimationBehavior())->jinit_IndexedAnimationBehavior_2($this->loopTotal, $this->frameDelayTime);
    }
}

\org\allbinary\animation\IndexedAnimationBehaviorFactory::jclinit();

