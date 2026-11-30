<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\paint;

class StringLocationPaintable extends \org\allbinary\graphics\paint\LocationPaintable {
    public $value = null;
    public static $jci_StringLocationPaintable = false;

    public static function jclinit() {
        if (self::$jci_StringLocationPaintable) {
            return;
        }
        self::$jci_StringLocationPaintable = true;
    }

    public function initFields_StringLocationPaintable() {
        return $this;
    }
    public function jinit_StringLocationPaintable_1($value) {
        $this->jinit_LocationPaintable_0();
        $this->initFields_StringLocationPaintable();
        $this->value = $value;
        return $this;
    }
    public function paintXY_3($graphics, $x, $y) {
        $graphics->drawString_4($this->value, $x, $y, 0);
    }
}

\org\allbinary\graphics\paint\StringLocationPaintable::jclinit();

