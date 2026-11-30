<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\paint;

class LocationPaintable extends \java\lang\Object_ implements \org\allbinary\graphics\paint\LocationPaintableInterface {
    public static $jci_LocationPaintable = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_LocationPaintable) {
            return;
        }
        self::$jci_LocationPaintable = true;
        self::$instance = (new \org\allbinary\graphics\paint\LocationPaintable())->jinit_LocationPaintable_0();
    }

    public function initFields_LocationPaintable() {
        return $this;
    }

    public function jinit_LocationPaintable_0() {
        $this->jinit_Object_0();
        $this->initFields_LocationPaintable();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function paintXY_3($graphics, $x, $y) {
    }
}

\org\allbinary\graphics\paint\LocationPaintable::jclinit();

