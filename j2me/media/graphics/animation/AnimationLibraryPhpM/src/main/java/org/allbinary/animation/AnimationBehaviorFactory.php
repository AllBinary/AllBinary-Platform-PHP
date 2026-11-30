<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation;

class AnimationBehaviorFactory extends \java\lang\Object_ {
    public static $jci_AnimationBehaviorFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_AnimationBehaviorFactory) {
            return;
        }
        self::$jci_AnimationBehaviorFactory = true;
        self::$instance = (new \org\allbinary\animation\AnimationBehaviorFactory())->jinit_AnimationBehaviorFactory_0();
    }

    public function initFields_AnimationBehaviorFactory() {
        return $this;
    }

    public function jinit_AnimationBehaviorFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_AnimationBehaviorFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function getOrCreateInstance_0() {
        return \org\allbinary\animation\AnimationBehavior::getInstance_0();
    }
}

\org\allbinary\animation\AnimationBehaviorFactory::jclinit();

