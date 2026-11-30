<?php
// Generated Code Do Not Modify
namespace org\allbinary\layer\event;

class ScrollMapEvent extends \org\allbinary\logic\util\event\AllBinaryEventObject {
    public $dx = 0;
    public $dy = 0;
    public static $jci_ScrollMapEvent = false;

    public static function jclinit() {
        if (self::$jci_ScrollMapEvent) {
            return;
        }
        self::$jci_ScrollMapEvent = true;
    }

    public function initFields_ScrollMapEvent() {
        return $this;
    }
    public function jinit_ScrollMapEvent_1($anyType) {
        $this->jinit_AllBinaryEventObject_1($anyType);
        $this->initFields_ScrollMapEvent();
        return $this;
    }
    public function setDx_1($dx) {
        $this->dx = $dx;
    }
    public function getDx_0() {
        return $this->dx;
    }
    public function setDy_1($dy) {
        $this->dy = $dy;
    }
    public function getDy_0() {
        return $this->dy;
    }
    public function setDxDy_2($dx, $dy) {
        $this->dx = $dx;
        $this->dy = $dy;
    }
}

\org\allbinary\layer\event\ScrollMapEvent::jclinit();

