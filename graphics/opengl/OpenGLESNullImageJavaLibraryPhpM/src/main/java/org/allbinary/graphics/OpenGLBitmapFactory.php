<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics;

class OpenGLBitmapFactory extends \org\allbinary\platform\graphics\PlatformBitmapBaseFactory {
    public $ARGB_8888 = null;
    public static $jci_OpenGLBitmapFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_OpenGLBitmapFactory) {
            return;
        }
        self::$jci_OpenGLBitmapFactory = true;
        self::$instance = (new \org\allbinary\graphics\OpenGLBitmapFactory())->jinit_OpenGLBitmapFactory_0();
    }

    public function initFields_OpenGLBitmapFactory() {
        $this->ARGB_8888 = (new \org\allbinary\graphics\OpenGLBitmapConfig())->jinit_OpenGLBitmapConfig_1(\org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT);
        return $this;
    }

    public function jinit_OpenGLBitmapFactory_0() {
        $this->jinit_PlatformBitmapBaseFactory_0();
        $this->initFields_OpenGLBitmapFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function createBitmap_3($width, $height, $config) {
        return (new \org\allbinary\graphics\OpenGLBitmap())->jinit_OpenGLBitmap_1(\org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT);
    }
    public function decodeStream_1($inputStream) {
        return (new \org\allbinary\graphics\OpenGLBitmap())->jinit_OpenGLBitmap_1(\org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT);
    }
    public function createBitmap_1($image) {
        return (new \org\allbinary\graphics\OpenGLBitmap())->jinit_OpenGLBitmap_1(\org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT);
    }
}

\org\allbinary\graphics\OpenGLBitmapFactory::jclinit();

