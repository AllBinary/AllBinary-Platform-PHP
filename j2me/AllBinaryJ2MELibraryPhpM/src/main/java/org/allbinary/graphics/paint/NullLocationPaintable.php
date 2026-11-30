<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\paint;

class NullLocationPaintable extends \org\allbinary\graphics\paint\LocationPaintable {
    public static $jci_NullLocationPaintable = false;
    public static $instanceC = null;

    public static function jclinit() {
        if (self::$jci_NullLocationPaintable) {
            return;
        }
        self::$jci_NullLocationPaintable = true;
        self::$instanceC = (new \org\allbinary\graphics\paint\NullLocationPaintable())->jinit_NullLocationPaintable_0();
    }

    public function initFields_NullLocationPaintable() {
        return $this;
    }

    public function jinit_NullLocationPaintable_0() {
        $this->jinit_LocationPaintable_0();
        $this->initFields_NullLocationPaintable();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instanceC;
    }
}

\org\allbinary\graphics\paint\NullLocationPaintable::jclinit();

