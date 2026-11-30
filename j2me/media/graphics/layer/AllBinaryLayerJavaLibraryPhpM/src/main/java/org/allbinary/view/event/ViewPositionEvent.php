<?php
// Generated Code Do Not Modify
namespace org\allbinary\view\event;

class ViewPositionEvent extends \org\allbinary\logic\util\event\AllBinaryEventObject {
    public static $jci_ViewPositionEvent = false;

    public static function jclinit() {
        if (self::$jci_ViewPositionEvent) {
            return;
        }
        self::$jci_ViewPositionEvent = true;
    }

    public function initFields_ViewPositionEvent() {
        return $this;
    }
    public function jinit_ViewPositionEvent_1($anyType) {
        $this->jinit_AllBinaryEventObject_1($anyType);
        $this->initFields_ViewPositionEvent();
        return $this;
    }
}

\org\allbinary\view\event\ViewPositionEvent::jclinit();

