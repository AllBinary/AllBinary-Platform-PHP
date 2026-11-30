<?php
// Generated Code Do Not Modify
namespace org\allbinary\image\opengles;

class OpenGLESGL10ImageFactory extends \org\allbinary\image\opengles\OpenGLImageFactory {
    public static $jci_OpenGLESGL10ImageFactory = false;

    public static function jclinit() {
        if (self::$jci_OpenGLESGL10ImageFactory) {
            return;
        }
        self::$jci_OpenGLESGL10ImageFactory = true;
    }

    public function initFields_OpenGLESGL10ImageFactory() {
        return $this;
    }

    public function jinit_OpenGLESGL10ImageFactory_0() {
        $this->jinit_OpenGLImageFactory_0();
        $this->initFields_OpenGLESGL10ImageFactory();
        return $this;
    }
    public function getInstance_3($image, $bitmapFactory, $textureFactory) {
        return (new \org\allbinary\image\opengles\OpenGLESGL10Image())->jinit_OpenGLESGL10Image_3($image, $bitmapFactory, $textureFactory);
    }
}

\org\allbinary\image\opengles\OpenGLESGL10ImageFactory::jclinit();

