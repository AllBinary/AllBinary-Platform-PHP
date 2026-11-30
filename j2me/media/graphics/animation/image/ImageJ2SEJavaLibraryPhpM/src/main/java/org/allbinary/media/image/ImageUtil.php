<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\image;

class ImageUtil extends \java\lang\Object_ {
    public $commonStrings = null;
    public $commonSeps = null;
    public $IIOIMAGE_POOL_NAME = null;
    public $CREATE_BUFFERED_IMAGE = null;
    public static $jci_ImageUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ImageUtil) {
            return;
        }
        self::$jci_ImageUtil = true;
        self::$instance = (new \org\allbinary\media\image\ImageUtil())->jinit_ImageUtil_0();
    }

    public function initFields_ImageUtil() {
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->commonSeps = \org\allbinary\string\CommonSeps::getInstance_0();
        $this->IIOIMAGE_POOL_NAME = 'IIOIMAGE_POOL_NAME';
        $this->CREATE_BUFFERED_IMAGE = 'createBufferedImage';
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_ImageUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_ImageUtil();
        return $this;
    }
    public function getDefaultConfiguration_0() {
        $ge = \java\awt\GraphicsEnvironment::getLocalGraphicsEnvironment_0();
        $gd = $ge->getDefaultScreenDevice_0();
        return $gd->getDefaultConfiguration_0();
    }
    public function create_2($width, $height) {
        $graphicsConfiguration = $this->getDefaultConfiguration_0();
        return $graphicsConfiguration->createCompatibleImage_3($width, $height, \java\awt\Transparency::$TRANSLUCENT);
    }
    public function createBufferedImageForResize_3($bufferedImageArray, $percent, $scale) {
        $size = \count($bufferedImageArray);
        $scaledBufferedImageArray = \JR::newArray($size, null);
        $bufferedImage = null;
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $bufferedImage = $bufferedImageArray[$index];
            $newWidth = (\JR::idiv(\JR::i32($bufferedImage->getWidth_0() * $percent), 100));
            $newHeight = (\JR::idiv(\JR::i32($bufferedImage->getHeight_0() * $percent), 100));
            $scaledBufferedImageArray[$index] = $this->createBufferedImage_4($bufferedImage, $newWidth, $newHeight, $scale);
        }
        return $scaledBufferedImageArray;
    }
    public function createBufferedImage2_3($bufferedImageArray, $percent, $scale) {
        $size = \count($bufferedImageArray);
        $scaledBufferedImageArray = \JR::newArray($size, null);
        $bufferedImage = null;
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $bufferedImage = $bufferedImageArray[$index];
            $newWidth = \JR::d2i((\JR::f32(\JR::f32($bufferedImage->getWidth_0()) * $percent)));
            $newHeight = \JR::d2i((\JR::f32(\JR::f32($bufferedImage->getHeight_0()) * $percent)));
            $scaledBufferedImageArray[$index] = $this->createBufferedImage_4($bufferedImage, $newWidth, $newHeight, $scale);
        }
        return $scaledBufferedImageArray;
    }
    public function createBufferedImage3_4($bufferedImageArray, $width, $height, $scale) {
        $size = \count($bufferedImageArray);
        $scaledBufferedImageArray = \JR::newArray($size, null);
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $scaledBufferedImageArray[$index] = $this->createBufferedImage_4($bufferedImageArray[$index], $width, $height, $scale);
        }
        return $scaledBufferedImageArray;
    }
    public function createBufferedImageForSave_3($bufferedImage, $newWidth, $newHeight) {
        return $this->createBufferedImage_4($bufferedImage, $newWidth, $newHeight, true);
    }
    public function createBufferedImage_4($bufferedImage, $newWidth, $newHeight, $scale) {
        return $this->createBufferedImageAllowTranslate_5($bufferedImage, $newWidth, $newHeight, $scale, false);
    }
    public function createBufferedImageAllowTranslate_5($bufferedImage, $newWidth, $newHeight, $scale, $allowTranslate) {
        $width = ((float) ($bufferedImage->getWidth_0()));
        $height = ((float) ($bufferedImage->getHeight_0()));
        $d_newWidth = ((float) ($newWidth));
        $d_newHeight = ((float) ($newHeight));
        $widthRatio = \JR::ddiv($d_newWidth, $width);
        $heightRatio = \JR::ddiv($d_newHeight, $height);
        $ratioX = 1.0;
        $ratioY = 1.0;
        if ($scale) {
            $ratioX = $widthRatio;
            $ratioY = $heightRatio;
        }
        $affineTransform = \java\awt\geom\AffineTransform::getScaleInstance_2($ratioX, $ratioY);
        if (((!$scale) && $allowTranslate)) {
            $dx = \JR::ddiv(((((float) ($newWidth)) - $width)), 2.0);
            $dy = \JR::ddiv(((((float) ($newHeight)) - $height)), 2.0);
            $affineTransform->translate_2($dx, $dy);
        }
        $newBufferedImage = (new \java\awt\image\BufferedImage())->jinit_BufferedImage_3($newWidth, $newHeight, \java\awt\image\BufferedImage::$TYPE_INT_ARGB_PRE);
        $graphics = $newBufferedImage->createGraphics_0();
        $graphics->drawRenderedImage_2($bufferedImage, $affineTransform);
        return $newBufferedImage;
    }
    public function createBufferedImageWithLargerCanvas_3($bufferedImage, $newWidth, $newHeight) {
        $width = ((float) ($bufferedImage->getWidth_0()));
        $height = ((float) ($bufferedImage->getHeight_0()));
        $d_newWidth = ((float) ($newWidth));
        $d_newHeight = ((float) ($newHeight));
        $widthRatio = \JR::ddiv($d_newWidth, $width);
        $heightRatio = \JR::ddiv($d_newHeight, $height);
        $dx2 = \JR::d2i(((((float) ($newWidth)) - $width)));
        $dy2 = \JR::d2i(((((float) ($newHeight)) - $height)));
        $dx = \JR::idiv($dx2, 2);
        $dy = \JR::idiv($dy2, 2);
        $dx4 = \JR::idiv($dx2, 4);
        $dy4 = \JR::idiv($dy2, 4);
        $newBufferedImage = (new \java\awt\image\BufferedImage())->jinit_BufferedImage_3($newWidth, $newHeight, \java\awt\image\BufferedImage::$TYPE_INT_ARGB_PRE);
        $graphics = $newBufferedImage->createGraphics_0();
        $graphics->drawImage_4($bufferedImage, $dx4, $dy4, null);
        return $newBufferedImage;
    }
    public function convertToBufferedImage_1($toolkitImage) {
        if (($toolkitImage === null)) {
            return null;
        }
        $bufferedImage = (new \java\awt\image\BufferedImage())->jinit_BufferedImage_3($toolkitImage->getWidth_1(null), $toolkitImage->getHeight_1(null), \java\awt\image\BufferedImage::$TYPE_INT_ARGB);
        $g2d = $bufferedImage->createGraphics_0();
        $g2d->drawImage_4($toolkitImage, 0, 0, null);
        $g2d->dispose_0();
        return $bufferedImage;
    }
    public function getBufferedImage_1($image) {
        $bufferedImage = null;
        if ($image->isMutable_0()) {
            $j2seImage = $image;
            $bufferedImage = $j2seImage->getImage_0();
        } else {
            $j2seImage = $image;
            $bufferedImage = $j2seImage->getImage_0();
        }
        return $bufferedImage;
    }
    public function toString_1($bufferedImage) {
        $commonLabels = \org\allbinary\string\CommonLabels::getInstance_0();
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1(' BufferedImage -');
        $stringBuffer->append_1($commonLabels->WIDTH_LABEL);
        $stringBuffer->appendint_1($bufferedImage->getWidth_0());
        $stringBuffer->append_1($commonLabels->HEIGHT_LABEL);
        $stringBuffer->appendint_1($bufferedImage->getHeight_0());
        $stringBuffer->append_1(' Type: ');
        $stringBuffer->appendint_1($bufferedImage->getType_0());
        return $stringBuffer->toString_0();
    }
}

\org\allbinary\media\image\ImageUtil::jclinit();

