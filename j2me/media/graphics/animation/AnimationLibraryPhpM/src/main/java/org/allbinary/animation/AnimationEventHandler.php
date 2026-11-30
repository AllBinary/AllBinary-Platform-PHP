<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation;

class AnimationEventHandler extends \org\allbinary\logic\util\event\handler\BasicEventHandler {
    public static $jci_AnimationEventHandler = false;
    public static $eventHandler = null;

    public static function jclinit() {
        if (self::$jci_AnimationEventHandler) {
            return;
        }
        self::$jci_AnimationEventHandler = true;
        self::$eventHandler = (new \org\allbinary\animation\AnimationEventHandler())->jinit_AnimationEventHandler_0();
    }

    public function initFields_AnimationEventHandler() {
        return $this;
    }
    public function jinit_AnimationEventHandler_0() {
        $this->jinit_BasicEventHandler_0();
        $this->initFields_AnimationEventHandler();
        return $this;
    }
    public static function getInstance_0() {
        return self::$eventHandler;
    }
}

\org\allbinary\animation\AnimationEventHandler::jclinit();

