<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\paint;

class StatePaintable extends \org\allbinary\graphics\paint\Paintable implements \org\allbinary\graphics\displayable\StateControlledInterface {
    public static $jci_StatePaintable = false;

    public static function jclinit() {
        if (self::$jci_StatePaintable) {
            return;
        }
        self::$jci_StatePaintable = true;
    }

    public function initFields_StatePaintable() {
        return $this;
    }
    public function jinit_StatePaintable_0() {
        $this->jinit_Paintable_0();
        $this->initFields_StatePaintable();
        return $this;
    }
    public function setState_1($state) {
    }
}

\org\allbinary\graphics\paint\StatePaintable::jclinit();

