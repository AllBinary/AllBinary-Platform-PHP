<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\paint;

class NullInitUpdatePaintable extends \org\allbinary\graphics\paint\InitUpdatePaintable {
    public static $jci_NullInitUpdatePaintable = false;
    public static $SINGLETON = null;

    public static function jclinit() {
        if (self::$jci_NullInitUpdatePaintable) {
            return;
        }
        self::$jci_NullInitUpdatePaintable = true;
        self::$SINGLETON = (new \org\allbinary\graphics\paint\NullInitUpdatePaintable())->jinit_NullInitUpdatePaintable_0();
    }

    public function initFields_NullInitUpdatePaintable() {
        return $this;
    }
    public function jinit_NullInitUpdatePaintable_0() {
        $this->jinit_InitUpdatePaintable_0();
        $this->initFields_NullInitUpdatePaintable();
        return $this;
    }
    public static function getInstance_0() {
        return self::$SINGLETON;
    }
}

\org\allbinary\graphics\paint\NullInitUpdatePaintable::jclinit();

