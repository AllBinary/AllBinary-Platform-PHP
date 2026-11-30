<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics;

class ScreenCaptureFactory extends \java\lang\Object_ {
    public static $jci_ScreenCaptureFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ScreenCaptureFactory) {
            return;
        }
        self::$jci_ScreenCaptureFactory = true;
        self::$instance = \org\allbinary\graphics\ScreenCaptureNoneFactory::getInstance_0();
    }

    public function initFields_ScreenCaptureFactory() {
        return $this;
    }

    public function jinit_ScreenCaptureFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_ScreenCaptureFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\graphics\ScreenCaptureFactory::jclinit();

