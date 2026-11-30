<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\image;

class ImageModifierUtil extends \java\lang\Object_ {
    public $imageUtil = null;
    public $colorArray = null;
    public static $jci_ImageModifierUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ImageModifierUtil) {
            return;
        }
        self::$jci_ImageModifierUtil = true;
        self::$instance = (new \org\allbinary\media\image\ImageModifierUtil())->jinit_ImageModifierUtil_0();
    }

    public function initFields_ImageModifierUtil() {
        $this->imageUtil = \org\allbinary\media\image\ImageUtil::getInstance_0();
        $this->colorArray = \JR::newArray(1, 0);
        return $this;
    }

    public function jinit_ImageModifierUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_ImageModifierUtil();
        return $this;
    }
    public static function getInstanceOrCreate_0() {
        return self::$instance;
    }
    public function setBasicColorP_1($basicColor) {
    }
    public function setColor_4($unusedOriginalImage, $image, $imageIndex, $basicColor) {
        $newBufferedImage = $this->imageUtil->getBufferedImage_1($image);
        $r = $basicColor->red;
        $g = $basicColor->green;
        $b = $basicColor->blue;
        $width = $image->getWidth_0();
        $height = $image->getHeight_0();
        $colorModel = null;
        $dataElements = null;
        $ax = 0;
        $rx = 0;
        $gx = 0;
        $bx = 0;
        $index = 0;
        for (; ($index < $width); $index = \JR::i32($index + 1)) {
            $index2 = 0;
            for (; ($index2 < $height); $index2 = \JR::i32($index2 + 1)) {
                $colorModel = $newBufferedImage->getColorModel_0();
                $dataElements = $newBufferedImage->getRaster_0()->getDataElements_3($index, $index2, null);
                $ax = $colorModel->getAlpha_1($dataElements);
                $rx = $colorModel->getRed_1($dataElements);
                $gx = $colorModel->getGreen_1($dataElements);
                $bx = $colorModel->getBlue_1($dataElements);
                if (((($rx != 0) || ($gx != 0)) || ($bx != 0))) {
                    $newBufferedImage->setRGB_3($index, $index2, ((((\JR::shl($ax, 24)) | (\JR::shl($r, 16))) | (\JR::shl($g, 8))) | ($b)));
                }
            }
        }
    }
    public function changeColor_4($unusedOriginalImage, $image, $imageIndex, $basicColor) {
        $newBufferedImage = $this->imageUtil->getBufferedImage_1($image);
        $MAX = 255.0;
        $r = \JR::f32(\JR::ddiv((\JR::f32($basicColor->red)), $MAX));
        $g = \JR::f32(\JR::ddiv((\JR::f32($basicColor->green)), $MAX));
        $b = \JR::f32(\JR::ddiv((\JR::f32($basicColor->blue)), $MAX));
        $width = $image->getWidth_0();
        $height = $image->getHeight_0();
        $colorModel = null;
        $dataElements = null;
        $ax = 0;
        $rx = 0;
        $gx = 0;
        $bx = 0;
        $index = 0;
        for (; ($index < $width); $index = \JR::i32($index + 1)) {
            $index2 = 0;
            for (; ($index2 < $height); $index2 = \JR::i32($index2 + 1)) {
                $colorModel = $newBufferedImage->getColorModel_0();
                $dataElements = $newBufferedImage->getRaster_0()->getDataElements_3($index, $index2, null);
                $ax = $colorModel->getAlpha_1($dataElements);
                $rx = $colorModel->getRed_1($dataElements);
                $gx = $colorModel->getGreen_1($dataElements);
                $bx = $colorModel->getBlue_1($dataElements);
                $rx = \JR::d2i(\JR::f32($rx * $r));
                $gx = \JR::d2i(\JR::f32($gx * $g));
                $bx = \JR::d2i(\JR::f32($bx * $b));
                $newBufferedImage->setRGB_3($index, $index2, ((((\JR::shl($ax, 24)) | (\JR::shl($rx, 16))) | (\JR::shl($gx, 8))) | ($bx)));
            }
        }
    }
    public function setAlpha_4($unusedOriginalImage, $image, $imageIndex, $alphaInt) {
        $alpha = \JR::i8($alphaInt);
        $newBufferedImage = $this->imageUtil->getBufferedImage_1($image);
        $width = $image->getWidth_0();
        $height = $image->getHeight_0();
        $raster = $newBufferedImage->getAlphaRaster_0();
        $index = 0;
        for (; ($index < $width); $index = \JR::i32($index + 1)) {
            $index2 = 0;
            for (; ($index2 < $height); $index2 = \JR::i32($index2 + 1)) {
                $raster->getPixel_3($index, $index2, $this->colorArray);
                $this->colorArray[0] = ($alpha & $this->colorArray[0]);
                $raster->setPixel_3($index, $index2, $this->colorArray);
            }
        }
    }
    public function getImageArray_1($originalImageArray) {
        try {
            $newImageArray = \JR::newArray(\count($originalImageArray), null);
            $size = \count($newImageArray);
            $originalImage = null;
            $index = 0;
            for (; ($index < $size); $index = \JR::i32($index + 1)) {
                $originalImage = $originalImageArray[$index];
                $image = \org\allbinary\media\image\ImageCreationUtil::getInstance_0()->createImageWH_2($originalImage->getWidth_0(), $originalImage->getHeight_0());
                $image->getGraphics_0()->drawImage_4($originalImage, 0, 0, \org\allbinary\graphics\Anchor::$TOP_LEFT);
                $newImageArray[$index] = $image;
            }
            return $newImageArray;
        } catch (\Throwable $jxN75007) {
            $jcN75007 = \JR::caught($jxN75007);
            if (($jcN75007 instanceof \java\lang\Exception)) {
                $e = $jcN75007;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            \org\allbinary\logic\communication\log\PreLogUtil::putOE_4($commonStrings->EXCEPTION, $this, 'getImageArray', $e);
            return $originalImageArray;
            } else {
                throw $jxN75007;
            }
        }
    }
    public function handleImage_3($imageArray, $index, $image) {
    }
    public function reset_0() {
    }
}

\org\allbinary\media\image\ImageModifierUtil::jclinit();

