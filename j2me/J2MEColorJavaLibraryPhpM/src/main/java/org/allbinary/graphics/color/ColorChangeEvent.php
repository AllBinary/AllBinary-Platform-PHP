<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\color;

class ColorChangeEvent extends \org\allbinary\logic\util\event\AllBinaryEventObject {
    public $basicColor = null;
    public static $jci_ColorChangeEvent = false;

    public static function jclinit() {
        if (self::$jci_ColorChangeEvent) {
            return;
        }
        self::$jci_ColorChangeEvent = true;
    }

    public function initFields_ColorChangeEvent() {
        $this->basicColor = \org\allbinary\graphics\color\BasicColorFactory::getInstance_0()->WHITE;
        return $this;
    }
    public function jinit_ColorChangeEvent_1($anyType) {
        $this->jinit_AllBinaryEventObject_1($anyType);
        $this->initFields_ColorChangeEvent();
        return $this;
    }
    public function setBasicColorP_1($basicColor) {
        $this->basicColor = $basicColor;
    }
    public function getBasicColorP_0() {
        return $this->basicColor;
    }
}

\org\allbinary\graphics\color\ColorChangeEvent::jclinit();

