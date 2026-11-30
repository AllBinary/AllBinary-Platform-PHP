<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\event;

class VirtualKeyboardEvent extends \org\allbinary\logic\util\event\AllBinaryEventObject {
    public static $jci_VirtualKeyboardEvent = false;

    public static function jclinit() {
        if (self::$jci_VirtualKeyboardEvent) {
            return;
        }
        self::$jci_VirtualKeyboardEvent = true;
    }

    public function initFields_VirtualKeyboardEvent() {
        return $this;
    }
    public function jinit_VirtualKeyboardEvent_1($anyType) {
        $this->jinit_AllBinaryEventObject_1($anyType);
        $this->initFields_VirtualKeyboardEvent();
        return $this;
    }
}

\org\allbinary\input\event\VirtualKeyboardEvent::jclinit();

