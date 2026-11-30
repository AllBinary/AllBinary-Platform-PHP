<?php
// Generated Code Do Not Modify
namespace org\allbinary\image\opengles;

class OpenGLESGL11VBOImageFactory extends \org\allbinary\image\opengles\OpenGLImageFactory {
    public static $jci_OpenGLESGL11VBOImageFactory = false;

    public static function jclinit() {
        if (self::$jci_OpenGLESGL11VBOImageFactory) {
            return;
        }
        self::$jci_OpenGLESGL11VBOImageFactory = true;
    }

    public function initFields_OpenGLESGL11VBOImageFactory() {
        return $this;
    }

    public function jinit_OpenGLESGL11VBOImageFactory_0() {
        $this->jinit_OpenGLImageFactory_0();
        $this->initFields_OpenGLESGL11VBOImageFactory();
        return $this;
    }
    public function getInstance_3($image, $bitmapFactory, $textureFactory) {
        return (new \org\allbinary\image\opengles\OpenGLESGL10Image())->jinit_OpenGLESGL10Image_3($image, $bitmapFactory, $textureFactory);
    }
}

\org\allbinary\image\opengles\OpenGLESGL11VBOImageFactory::jclinit();

