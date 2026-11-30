<?php
// Generated Code Do Not Modify
namespace org\allbinary\bounds\event;

class BoundsChangeEvent extends \org\allbinary\logic\util\event\AllBinaryEventObject {
    public static $jci_BoundsChangeEvent = false;

    public static function jclinit() {
        if (self::$jci_BoundsChangeEvent) {
            return;
        }
        self::$jci_BoundsChangeEvent = true;
    }

    public function initFields_BoundsChangeEvent() {
        return $this;
    }
    public function jinit_BoundsChangeEvent_1($rectangle) {
        $this->jinit_AllBinaryEventObject_1($rectangle);
        $this->initFields_BoundsChangeEvent();
        return $this;
    }
    public function getRectangle_0() {
        return $this->getSource_0();
    }
}

\org\allbinary\bounds\event\BoundsChangeEvent::jclinit();

