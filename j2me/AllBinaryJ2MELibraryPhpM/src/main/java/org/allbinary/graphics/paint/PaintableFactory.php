<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\paint;

class PaintableFactory extends \java\lang\Object_ {
    public static $jci_PaintableFactory = false;

    public static function jclinit() {
        if (self::$jci_PaintableFactory) {
            return;
        }
        self::$jci_PaintableFactory = true;
    }

    public function initFields_PaintableFactory() {
        return $this;
    }

    public function jinit_PaintableFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_PaintableFactory();
        return $this;
    }
    public function getInstance_0() {
        return \org\allbinary\graphics\paint\NullPaintable::getInstance_0();
    }
}

\org\allbinary\graphics\paint\PaintableFactory::jclinit();

