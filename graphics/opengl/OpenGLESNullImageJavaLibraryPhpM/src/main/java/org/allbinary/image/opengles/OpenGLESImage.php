<?php
// Generated Code Do Not Modify
namespace org\allbinary\image\opengles;

class OpenGLESImage extends \javax\microedition\lcdui\Image implements \org\allbinary\image\opengles\OpenGLSurfaceChangedInterface {
    public $commonStrings = null;
    public $textureFactory = null;
    public $openGLBitmap = null;
    public $openGLESImageProperties = null;
    public $imageProcessor = null;
    public $openGLESImageTranslate = null;
    public static $jci_OpenGLESImage = false;
    public static $NULL_OPENGL_IMAGE = null;
    public static $texture2dList = null;
    public static $TYPE = 4;

    public static function jclinit() {
        if (self::$jci_OpenGLESImage) {
            return;
        }
        self::$jci_OpenGLESImage = true;
        self::$NULL_OPENGL_IMAGE = (new \org\allbinary\image\opengles\OpenGLESImage())->jinit_OpenGLESImage_3(\javax\microedition\lcdui\NullImage::$NULL_IMAGE, \org\allbinary\platform\graphics\PlatformBitmapBaseFactory::$NULL_PLATFORM_BITMAP_BASE_FACTORY, \org\allbinary\platform\opengles\PlatformTextureBaseFactory::$NULL_PLATFORM_TEXTURE_BASE_FACTORY);
        self::$texture2dList = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
    }

    public function initFields_OpenGLESImage() {
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->openGLESImageProperties = (new \org\allbinary\image\opengles\OpenGLESImageProperties())->jinit_OpenGLESImageProperties_0();
        $this->imageProcessor = \org\allbinary\image\opengles\OpenGLESImageProcessor::getInstance_0();
        $this->openGLESImageTranslate = \org\allbinary\image\opengles\OpenGLESImageTranslate::getInstance_0();
        return $this;
    }
    public function jinit_OpenGLESImage_3($image, $bitmapFactory, $textureFactory) {
        $this->jinit_Image_0();
        $this->initFields_OpenGLESImage();
        $this->openGLBitmap = $bitmapFactory->createBitmap_1($image);
        $this->textureFactory = $textureFactory;
        return $this;
    }
    public function set_1($gl) {
        throw \JR::t((new \java\lang\Exception())->jinit_Exception_1($this->commonStrings->NOT_IMPLEMENTED));
    }
    public function initTexture_1($gl) {
        return false;
    }
    public function drawRegion_9($gl, $viewHeight, $x_src, $y_src, $width, $height, $x, $y, $z) {
    }
    public function draw_4($gl, $x, $y, $z) {
    }
    public function getType_0() {
        return self::$TYPE;
    }
}

\org\allbinary\image\opengles\OpenGLESImage::jclinit();

