<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\displayable\screen;

class AboutPaintableFactory extends \java\lang\Object_ {
    public $paintableArray = null;
    public static $jci_AboutPaintableFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_AboutPaintableFactory) {
            return;
        }
        self::$jci_AboutPaintableFactory = true;
        self::$instance = (new \org\allbinary\graphics\displayable\screen\AboutPaintableFactory())->jinit_AboutPaintableFactory_0();
    }

    public function initFields_AboutPaintableFactory() {
        $this->paintableArray = \JR::arr([\org\allbinary\graphics\paint\NullPaintable::getInstance_0()]);
        return $this;
    }

    public function jinit_AboutPaintableFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_AboutPaintableFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\graphics\displayable\screen\AboutPaintableFactory::jclinit();

