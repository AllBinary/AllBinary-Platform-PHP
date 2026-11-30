<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\paint;

class ProcessPaintable extends \org\allbinary\graphics\paint\Paintable {
    public static $jci_ProcessPaintable = false;

    public static function jclinit() {
        if (self::$jci_ProcessPaintable) {
            return;
        }
        self::$jci_ProcessPaintable = true;
    }

    public function initFields_ProcessPaintable() {
        return $this;
    }

    public function jinit_ProcessPaintable_0() {
        $this->jinit_Paintable_0();
        $this->initFields_ProcessPaintable();
        return $this;
    }
    public function process_0() {
    }
}

\org\allbinary\graphics\paint\ProcessPaintable::jclinit();

