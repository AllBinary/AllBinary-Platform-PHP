<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics;

class ScreenListenerHandler extends \java\lang\Object_ {
    public $screenListenerInterface = null;
    public static $jci_ScreenListenerHandler = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ScreenListenerHandler) {
            return;
        }
        self::$jci_ScreenListenerHandler = true;
        self::$instance = (new \org\allbinary\graphics\ScreenListenerHandler())->jinit_ScreenListenerHandler_0();
    }

    public function initFields_ScreenListenerHandler() {
        $this->screenListenerInterface = (new \org\allbinary\graphics\ScreenEmptyListener())->jinit_ScreenEmptyListener_0();
        return $this;
    }

    public function jinit_ScreenListenerHandler_0() {
        $this->jinit_Object_0();
        $this->initFields_ScreenListenerHandler();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function setListener_1($screenListenerInterface) {
        $this->screenListenerInterface = $screenListenerInterface;
    }
    public function fireWithState_1($isFullScreen) {
        $this->screenListenerInterface->onFullScreen_1($isFullScreen);
    }
    public function fire_0() {
        $this->screenListenerInterface->onFullScreenDisplay_0();
    }
}

\org\allbinary\graphics\ScreenListenerHandler::jclinit();

