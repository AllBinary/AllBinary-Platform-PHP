<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\image;

class ImageJ2MEScaleUtil extends \java\lang\Object_ {
    public static $jci_ImageJ2MEScaleUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ImageJ2MEScaleUtil) {
            return;
        }
        self::$jci_ImageJ2MEScaleUtil = true;
        self::$instance = (new \org\allbinary\media\image\ImageJ2MEScaleUtil())->jinit_ImageJ2MEScaleUtil_0();
    }

    public function initFields_ImageJ2MEScaleUtil() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_ImageJ2MEScaleUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_ImageJ2MEScaleUtil();
        return $this;
    }
    public function scaleArray_3($images, $width, $height) {
        $scaledImages = \JR::newArray(\count($images), null);
        $index = \count($images);
        for (; (\JR::preInc($index, -1, 'INT') >= 0); ) {
            $scaledImages[$index] = $this->scale_3($images[$index], $width, $height);
        }
        return $scaledImages;
    }
    public function scale_3($image, $width, $height) {
        $sourceWidth = $image->getWidth_0();
        $sourceHeight = $image->getHeight_0();
        $originalData = \JR::newArray(\JR::i32($image->getWidth_0() * $image->getHeight_0()), 0);
        $image->getRGB_7($originalData, 0, $image->getWidth_0(), 0, 0, $image->getWidth_0(), $image->getHeight_0());
        $scaledData = \JR::newArray(\JR::i32($width * $height), 0);
        $heightRatioFactor = \JR::idiv((\JR::i32(8 * $sourceHeight)), $height);
        $widthRatioFactor = \JR::idiv((\JR::i32(8 * $sourceWidth)), $width);
        $scaledIndex = \JR::i32(\count($scaledData) - 1);
        $dx = 0;
        $dy = 0;
        $index = $height;
        for (; (\JR::preInc($index, -1, 'INT') >= 0); ) {
            $dy = \JR::shr((\JR::i32($index * $heightRatioFactor)), 3);
            $index2 = $width;
            for (; (\JR::preInc($index2, -1, 'INT') >= 0); ) {
                $dx = \JR::shr((\JR::i32($index2 * $widthRatioFactor)), 3);
                $scaledData[\JR::postInc($scaledIndex, -1, 'INT')] = $originalData[\JR::i32((\JR::i32($sourceWidth * $dy)) + $dx)];
            }
        }
        $scaledImage = \javax\microedition\lcdui\Image::createRGBImage_4($scaledData, $width, $height, true);
        return $scaledImage;
    }
}

\org\allbinary\media\image\ImageJ2MEScaleUtil::jclinit();

