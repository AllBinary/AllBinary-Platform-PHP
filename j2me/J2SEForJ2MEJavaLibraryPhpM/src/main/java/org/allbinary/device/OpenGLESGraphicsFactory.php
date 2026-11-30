<?php
// Generated Code Do Not Modify
namespace org\allbinary\device;

class OpenGLESGraphicsFactory extends \java\lang\Object_ {
    public static $jci_OpenGLESGraphicsFactory = false;

    public static function jclinit() {
        if (self::$jci_OpenGLESGraphicsFactory) {
            return;
        }
        self::$jci_OpenGLESGraphicsFactory = true;
    }

    public function initFields_OpenGLESGraphicsFactory() {
        return $this;
    }

    public function jinit_OpenGLESGraphicsFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_OpenGLESGraphicsFactory();
        return $this;
    }
    public function getOpenGLESGraphicsInstance_0() {
        return \org\allbinary\device\OpenGLESNullGraphicsFactory::getInstance_0();
    }
}

\org\allbinary\device\OpenGLESGraphicsFactory::jclinit();

