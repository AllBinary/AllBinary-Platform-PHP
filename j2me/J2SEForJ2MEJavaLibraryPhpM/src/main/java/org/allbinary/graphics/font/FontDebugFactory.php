<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\font;

class FontDebugFactory extends \java\lang\Object_ {
    public static $jci_FontDebugFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_FontDebugFactory) {
            return;
        }
        self::$jci_FontDebugFactory = true;
        self::$instance = (new \org\allbinary\graphics\font\FontDebugFactory())->jinit_FontDebugFactory_0();
    }

    public function initFields_FontDebugFactory() {
        return $this;
    }

    public function jinit_FontDebugFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_FontDebugFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function setFont_2($font, $graphics) {
        $graphics->setFont_1($font);
    }
}

\org\allbinary\graphics\font\FontDebugFactory::jclinit();

