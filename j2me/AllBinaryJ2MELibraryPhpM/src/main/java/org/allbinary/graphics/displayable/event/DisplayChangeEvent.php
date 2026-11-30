<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\displayable\event;

class DisplayChangeEvent extends \org\allbinary\logic\util\event\AllBinaryEventObject {
    public static $jci_DisplayChangeEvent = false;

    public static function jclinit() {
        if (self::$jci_DisplayChangeEvent) {
            return;
        }
        self::$jci_DisplayChangeEvent = true;
    }

    public function initFields_DisplayChangeEvent() {
        return $this;
    }
    public function jinit_DisplayChangeEvent_1($anyType) {
        $this->jinit_AllBinaryEventObject_1($anyType);
        $this->initFields_DisplayChangeEvent();
        return $this;
    }
}

\org\allbinary\graphics\displayable\event\DisplayChangeEvent::jclinit();

