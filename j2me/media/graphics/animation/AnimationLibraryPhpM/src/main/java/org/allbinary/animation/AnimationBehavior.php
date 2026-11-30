<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation;

class AnimationBehavior extends \java\lang\Object_ {
    public static $jci_AnimationBehavior = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_AnimationBehavior) {
            return;
        }
        self::$jci_AnimationBehavior = true;
        self::$instance = (new \org\allbinary\animation\AnimationBehavior())->jinit_AnimationBehavior_0();
    }

    public function initFields_AnimationBehavior() {
        return $this;
    }

    public function jinit_AnimationBehavior_0() {
        $this->jinit_Object_0();
        $this->initFields_AnimationBehavior();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function reset_0() {
    }
}

\org\allbinary\animation\AnimationBehavior::jclinit();

