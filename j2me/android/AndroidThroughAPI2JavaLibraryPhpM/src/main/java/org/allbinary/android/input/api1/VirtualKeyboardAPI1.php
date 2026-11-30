<?php
// Generated Code Do Not Modify
namespace org\allbinary\android\input\api1;

class VirtualKeyboardAPI1 extends \org\allbinary\android\input\VirtualKeyboard implements \org\allbinary\input\event\VirtualKeyboardEventListenerInterface {
    public static $jci_VirtualKeyboardAPI1 = false;
    public static $MIN_API = 1;
    public static $MAX_API = 2;

    public static function jclinit() {
        if (self::$jci_VirtualKeyboardAPI1) {
            return;
        }
        self::$jci_VirtualKeyboardAPI1 = true;
    }

    public function initFields_VirtualKeyboardAPI1() {
        return $this;
    }
    public function jinit_VirtualKeyboardAPI1_1($activity) {
        $this->jinit_VirtualKeyboard_0();
        $this->initFields_VirtualKeyboardAPI1();
        return $this;
    }
    public function onVirtualKeyboardEvent_1($virtualKeyboardEvent) {
        parent::onVirtualKeyboardEvent_1($virtualKeyboardEvent);
    }
    public function onEvent_1($eventObject) {
        parent::onEvent_1($eventObject);
    }
}

\org\allbinary\android\input\api1\VirtualKeyboardAPI1::jclinit();

