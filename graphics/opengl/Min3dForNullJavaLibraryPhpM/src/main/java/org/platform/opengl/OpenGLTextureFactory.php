<?php
// Generated Code Do Not Modify
namespace org\platform\opengl;

class OpenGLTextureFactory extends \org\allbinary\platform\opengles\PlatformTextureBaseFactory {
    public $gluUtils = null;
    public static $jci_OpenGLTextureFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_OpenGLTextureFactory) {
            return;
        }
        self::$jci_OpenGLTextureFactory = true;
        self::$instance = (new \org\platform\opengl\OpenGLTextureFactory())->jinit_OpenGLTextureFactory_0();
    }

    public function initFields_OpenGLTextureFactory() {
        $this->gluUtils = \org\platform\opengl\OpenGLGLUUtils::getInstance_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_OpenGLTextureFactory_0() {
        $this->jinit_PlatformTextureBaseFactory_0();
        $this->initFields_OpenGLTextureFactory();
        return $this;
    }
    public function load_6($gl, $target, $level, $image, $border, $flip) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
}

\org\platform\opengl\OpenGLTextureFactory::jclinit();

