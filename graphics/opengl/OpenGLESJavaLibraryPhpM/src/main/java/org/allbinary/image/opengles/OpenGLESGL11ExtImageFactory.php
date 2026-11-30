<?php
// Generated Code Do Not Modify
namespace org\allbinary\image\opengles;

class OpenGLESGL11ExtImageFactory extends \org\allbinary\image\opengles\OpenGLImageFactory {
    public static $jci_OpenGLESGL11ExtImageFactory = false;

    public static function jclinit() {
        if (self::$jci_OpenGLESGL11ExtImageFactory) {
            return;
        }
        self::$jci_OpenGLESGL11ExtImageFactory = true;
    }

    public function initFields_OpenGLESGL11ExtImageFactory() {
        return $this;
    }

    public function jinit_OpenGLESGL11ExtImageFactory_0() {
        $this->jinit_OpenGLImageFactory_0();
        $this->initFields_OpenGLESGL11ExtImageFactory();
        return $this;
    }
    public function getInstance_3($image, $bitmapFactory, $textureFactory) {
        return (new \org\allbinary\image\opengles\OpenGLESGL11ExtImage())->jinit_OpenGLESGL11ExtImage_3($image, $bitmapFactory, $textureFactory);
    }
}

\org\allbinary\image\opengles\OpenGLESGL11ExtImageFactory::jclinit();

