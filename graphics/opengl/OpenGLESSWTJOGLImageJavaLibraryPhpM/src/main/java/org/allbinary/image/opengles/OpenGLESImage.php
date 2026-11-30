<?php
// Generated Code Do Not Modify
namespace org\allbinary\image\opengles;

class OpenGLESImage extends \javax\microedition\lcdui\Image implements \org\allbinary\image\opengles\OpenGLSurfaceChangedInterface {
    public $logUtil = null;
    public $commonStrings = null;
    public $textureFactory = null;
    public $openGLBitmap = null;
    public $imageProcessor = null;
    public $openGLESImageTranslate = null;
    public $openGLESImageProperties = null;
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
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->imageProcessor = \org\allbinary\image\opengles\OpenGLESImageProcessor::getInstance_0();
        $this->openGLESImageTranslate = \org\allbinary\image\opengles\OpenGLESImageTranslate::getInstance_0();
        $this->openGLESImageProperties = (new \org\allbinary\image\opengles\OpenGLESImageProperties())->jinit_OpenGLESImageProperties_0();
        return $this;
    }
    public function jinit_OpenGLESImage_3($image, $bitmapFactory, $textureFactory) {
        $this->jinit_Image_2($image->getName_0(), \javax\microedition\lcdui\PostLoadImageProcessor::$NULL_POST_LOAD_IMAGE_PROCESSOR);
        $this->initFields_OpenGLESImage();
        $this->openGLBitmap = $bitmapFactory->createBitmap_1($image);
        $this->textureFactory = $textureFactory;
        \org\allbinary\image\opengles\OpenGLImageCacheFactory::getInstance_0()->init_1($this);
        $this->platformImage = \javax\microedition\lcdui\OpenGLESPostLoadPlatformImage::getInstance_0();
        return $this;
    }
    public function getHeight_0() {
        return \JR::d2i((($this->openGLBitmap->getHeight_0() * $this->openGLESImageProperties->scaleY2)));
    }
    public function getWidth_0() {
        return \JR::d2i((($this->openGLBitmap->getWidth_0() * $this->openGLESImageProperties->scaleX2)));
    }
    public function set_1($gl) {
        throw \JR::t((new \java\lang\Exception())->jinit_Exception_1($this->commonStrings->NOT_IMPLEMENTED));
    }
    public function initTexture_1($gl) {
        if ((!\JV::contains_1(self::$texture2dList, $this))) {
            self::$texture2dList->add_1($this);
            $textures = \JR::newArray(1, 0);
            $gl->glEnable_1(\javax\microedition\khronos\opengles\GL10_jstatics::$GL_TEXTURE_2D);
            if (($this->openGLESImageProperties->textureID != -1)) {
                $textures[0] = $this->openGLESImageProperties->textureID;
                $gl->glDeleteTextures_3(1, $textures, 0);
            }
            $gl->glGenTextures_3(1, $textures, 0);
            $this->openGLESImageProperties->textureID = $textures[0];
            $gl->glBindTexture_2(\javax\microedition\khronos\opengles\GL10_jstatics::$GL_TEXTURE_2D, $this->openGLESImageProperties->textureID);
            $gl->glTexParameterf_3(\javax\microedition\khronos\opengles\GL10_jstatics::$GL_TEXTURE_2D, \javax\microedition\khronos\opengles\GL10_jstatics::$GL_TEXTURE_MIN_FILTER, \javax\microedition\khronos\opengles\GL10_jstatics::$GL_NEAREST);
            $gl->glTexParameterf_3(\javax\microedition\khronos\opengles\GL10_jstatics::$GL_TEXTURE_2D, \javax\microedition\khronos\opengles\GL10_jstatics::$GL_TEXTURE_WRAP_S, \javax\microedition\khronos\opengles\GL10_jstatics::$GL_CLAMP_TO_EDGE);
            $gl->glTexParameterf_3(\javax\microedition\khronos\opengles\GL10_jstatics::$GL_TEXTURE_2D, \javax\microedition\khronos\opengles\GL10_jstatics::$GL_TEXTURE_WRAP_T, \javax\microedition\khronos\opengles\GL10_jstatics::$GL_CLAMP_TO_EDGE);
            return true;
        }
        return false;
    }
    public function drawRegion_9($gl, $viewHeight, $x_src, $y_src, $width, $height, $x, $y, $z) {
    }
    public function draw_4($gl, $x, $y, $z) {
    }
    public function getType_0() {
        return self::$TYPE;
    }
    public function toString_0() {
        $graphicsStrings = \org\allbinary\graphics\GraphicsStrings::getInstance_0();
        return (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($this->getName_0())->append_1(parent::toString_0())->append_1($graphicsStrings->OPACITY)->appendfloat_1($this->openGLESImageProperties->alphaf)->toString_0();
    }
}

\org\allbinary\image\opengles\OpenGLESImage::jclinit();

