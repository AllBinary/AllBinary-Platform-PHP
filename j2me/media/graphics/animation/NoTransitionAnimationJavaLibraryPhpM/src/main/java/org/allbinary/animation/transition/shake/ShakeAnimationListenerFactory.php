<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\transition\shake;

class ShakeAnimationListenerFactory extends \java\lang\Object_ {
    public static $jci_ShakeAnimationListenerFactory = false;

    public static function jclinit() {
        if (self::$jci_ShakeAnimationListenerFactory) {
            return;
        }
        self::$jci_ShakeAnimationListenerFactory = true;
    }

    public function initFields_ShakeAnimationListenerFactory() {
        return $this;
    }

    public function jinit_ShakeAnimationListenerFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_ShakeAnimationListenerFactory();
        return $this;
    }
    public static function getInstance_0() {
        return (new \org\allbinary\animation\transition\shake\NoShakeAnimationListener())->jinit_NoShakeAnimationListener_0();
    }
}

\org\allbinary\animation\transition\shake\ShakeAnimationListenerFactory::jclinit();

