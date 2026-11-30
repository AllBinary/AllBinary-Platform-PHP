<?php
// Generated Code Do Not Modify
namespace org\allbinary\android\input;

class VirtualKeyboard extends \java\lang\Object_ {
    public static $jci_VirtualKeyboard = false;
    public static $NULL_VIRTUAL_KEYBOARD = null;

    public static function jclinit() {
        if (self::$jci_VirtualKeyboard) {
            return;
        }
        self::$jci_VirtualKeyboard = true;
        self::$NULL_VIRTUAL_KEYBOARD = (new \org\allbinary\android\input\VirtualKeyboard())->jinit_VirtualKeyboard_0();
    }

    public function initFields_VirtualKeyboard() {
        return $this;
    }

    public function jinit_VirtualKeyboard_0() {
        $this->jinit_Object_0();
        $this->initFields_VirtualKeyboard();
        return $this;
    }
    public function onEvent_1($eventObject) {
        \org\allbinary\logic\communication\log\ForcedLogUtil::log_2(\org\allbinary\logic\util\event\EventStrings::getInstance_0()->PERFORMANCE_MESSAGE, $this);
    }
    public function onVirtualKeyboardEvent_1($virtualKeyboardEvent) {
    }
    public function forceHide_0() {
    }
    public function hide_0() {
    }
}

\org\allbinary\android\input\VirtualKeyboard::jclinit();

