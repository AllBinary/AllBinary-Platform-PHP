<?php
// Generated Code Do Not Modify
namespace org\allbinary\device;

class OpenGLESNullGraphicsFactory extends \java\lang\Object_ {
    public static $jci_OpenGLESNullGraphicsFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_OpenGLESNullGraphicsFactory) {
            return;
        }
        self::$jci_OpenGLESNullGraphicsFactory = true;
        self::$instance = (new \org\allbinary\device\OpenGLESGraphics())->jinit_OpenGLESGraphics_0();
    }

    public function initFields_OpenGLESNullGraphicsFactory() {
        return $this;
    }

    public function jinit_OpenGLESNullGraphicsFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_OpenGLESNullGraphicsFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\device\OpenGLESNullGraphicsFactory::jclinit();

