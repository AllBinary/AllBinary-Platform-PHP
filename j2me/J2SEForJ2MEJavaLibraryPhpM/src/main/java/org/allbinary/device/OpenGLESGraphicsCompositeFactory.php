<?php
// Generated Code Do Not Modify
namespace org\allbinary\device;

class OpenGLESGraphicsCompositeFactory extends \java\lang\Object_ {
    public $openGLESGraphicsFactory = null;
    public static $jci_OpenGLESGraphicsCompositeFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_OpenGLESGraphicsCompositeFactory) {
            return;
        }
        self::$jci_OpenGLESGraphicsCompositeFactory = true;
        self::$instance = (new \org\allbinary\device\OpenGLESGraphicsCompositeFactory())->jinit_OpenGLESGraphicsCompositeFactory_0();
    }

    public function initFields_OpenGLESGraphicsCompositeFactory() {
        $this->openGLESGraphicsFactory = (new \org\allbinary\device\OpenGLESGraphicsFactory())->jinit_OpenGLESGraphicsFactory_0();
        return $this;
    }

    public function jinit_OpenGLESGraphicsCompositeFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_OpenGLESGraphicsCompositeFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function set_1($openGLESGraphicsFactory) {
        $this->openGLESGraphicsFactory = $openGLESGraphicsFactory;
    }
    public function get_0() {
        return $this->openGLESGraphicsFactory;
    }
}

\org\allbinary\device\OpenGLESGraphicsCompositeFactory::jclinit();

