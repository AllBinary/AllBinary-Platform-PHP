<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\transition;

class RunAtEndAnimationListener extends \java\lang\Object_ implements \org\allbinary\animation\transition\AnimationListenerInterface {
    public $runnable = null;
    public static $jci_RunAtEndAnimationListener = false;

    public static function jclinit() {
        if (self::$jci_RunAtEndAnimationListener) {
            return;
        }
        self::$jci_RunAtEndAnimationListener = true;
    }

    public function initFields_RunAtEndAnimationListener() {
        return $this;
    }
    public function jinit_RunAtEndAnimationListener_1($runnable) {
        $this->jinit_Object_0();
        $this->initFields_RunAtEndAnimationListener();
        $this->runnable = $runnable;
        return $this;
    }
    public function onPlatformAnimationStart_0() {
    }
    public function onPlatformAnimationEnd_0() {
    }
    public function onPlatformAnimationRepeat_0() {
    }
}

\org\allbinary\animation\transition\RunAtEndAnimationListener::jclinit();

