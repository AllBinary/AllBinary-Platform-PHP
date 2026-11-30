<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\displayable\screen;

class FullScreenPaintableFactory extends \java\lang\Object_ {
    public $paintable = null;
    public static $jci_FullScreenPaintableFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_FullScreenPaintableFactory) {
            return;
        }
        self::$jci_FullScreenPaintableFactory = true;
        self::$instance = (new \org\allbinary\graphics\displayable\screen\FullScreenPaintableFactory())->jinit_FullScreenPaintableFactory_0();
    }

    public function initFields_FullScreenPaintableFactory() {
        $this->paintable = \org\allbinary\game\paint\FullScreenPaintable::getInstance_0();
        return $this;
    }

    public function jinit_FullScreenPaintableFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_FullScreenPaintableFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\graphics\displayable\screen\FullScreenPaintableFactory::jclinit();

