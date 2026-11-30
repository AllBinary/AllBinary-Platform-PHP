<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics;

class ResizableListenerHandler extends \java\lang\Object_ {
    public static $jci_ResizableListenerHandler = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ResizableListenerHandler) {
            return;
        }
        self::$jci_ResizableListenerHandler = true;
        self::$instance = (new \org\allbinary\graphics\ResizableListenerHandler())->jinit_ResizableListenerHandler_0();
    }

    public function initFields_ResizableListenerHandler() {
        return $this;
    }

    public function jinit_ResizableListenerHandler_0() {
        $this->jinit_Object_0();
        $this->initFields_ResizableListenerHandler();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function setListener_1($resizableListenerInterface) {
    }
    public function fire_1($isFullScreen) {
    }
    public function fireEvent_1($value) {
    }
}

\org\allbinary\graphics\ResizableListenerHandler::jclinit();

