<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics;

class ScreenEmptyListener extends \java\lang\Object_ implements \org\allbinary\graphics\ScreenListenerInterface {
    public static $jci_ScreenEmptyListener = false;

    public static function jclinit() {
        if (self::$jci_ScreenEmptyListener) {
            return;
        }
        self::$jci_ScreenEmptyListener = true;
    }

    public function initFields_ScreenEmptyListener() {
        return $this;
    }

    public function jinit_ScreenEmptyListener_0() {
        $this->jinit_Object_0();
        $this->initFields_ScreenEmptyListener();
        return $this;
    }
    public function onFullScreen_1($isFullScreen) {
    }
    public function onFullScreenDisplay_0() {
    }
}

\org\allbinary\graphics\ScreenEmptyListener::jclinit();

