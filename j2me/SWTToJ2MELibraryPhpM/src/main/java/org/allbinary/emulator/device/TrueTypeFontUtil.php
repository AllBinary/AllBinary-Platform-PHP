<?php
// Generated Code Do Not Modify
namespace org\allbinary\emulator\device;

class TrueTypeFontUtil extends \org\allbinary\emulator\device\TrueTypeFontUtilBase {
    public $preResourceImageUtil = null;
    public $widthFloatArray = null;
    public $fontImage = null;
    public $widthScale = 0.0;
    public static $jci_TrueTypeFontUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_TrueTypeFontUtil) {
            return;
        }
        self::$jci_TrueTypeFontUtil = true;
        self::$instance = (new \org\allbinary\emulator\device\TrueTypeFontUtil())->jinit_TrueTypeFontUtil_0();
    }

    public function initFields_TrueTypeFontUtil() {
        $this->preResourceImageUtil = \org\allbinary\image\PreResourceImageUtil::getInstance_0();
        $this->fontImage = \org\allbinary\image\opengles\OpenGLESImage::$NULL_OPENGL_IMAGE;
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_TrueTypeFontUtil_0() {
        $this->jinit_TrueTypeFontUtilBase_1(2);
        $this->initFields_TrueTypeFontUtil();
        if (\org\allbinary\AvianUtil::isAvian_0()) {
            $this->widthFloatArray = \JR::arr([\JR::f32(1504.0), \JR::f32(967.0), \JR::f32(527.0), \JR::f32(961.0), \JR::f32(957.0), \JR::f32(1087.0), \JR::f32(920.0), \JR::f32(954.0), \JR::f32(973.0), \JR::f32(961.0), \JR::f32(955.0), \JR::f32(1296.0), \JR::f32(1013.0), \JR::f32(1106.0), \JR::f32(1167.0), \JR::f32(815.0), \JR::f32(815.0), \JR::f32(1216.0), \JR::f32(1110.0), \JR::f32(170.0), \JR::f32(520.0), \JR::f32(1056.0), \JR::f32(815.0), \JR::f32(1448.0), \JR::f32(1142.0), \JR::f32(1345.0), \JR::f32(927.0), \JR::f32(1345.0), \JR::f32(1030.0), \JR::f32(920.0), \JR::f32(1096.0), \JR::f32(1119.0), \JR::f32(1219.0), \JR::f32(1841.0), \JR::f32(1166.0), \JR::f32(1147.0), \JR::f32(1005.0), \JR::f32(879.0), \JR::f32(965.0), \JR::f32(792.0), \JR::f32(964.0), \JR::f32(927.0), \JR::f32(753.0), \JR::f32(1034.0), \JR::f32(916.0), \JR::f32(196.0), \JR::f32(469.0), \JR::f32(877.0), \JR::f32(166.0), \JR::f32(1563.0), \JR::f32(916.0), \JR::f32(1007.0), \JR::f32(965.0), \JR::f32(964.0), \JR::f32(631.0), \JR::f32(777.0), \JR::f32(649.0), \JR::f32(917.0), \JR::f32(1026.0), \JR::f32(1548.0), \JR::f32(993.0), \JR::f32(1028.0), \JR::f32(795.0), \JR::f32(241.0), \JR::f32(798.0), \JR::f32(241.0), \JR::f32(905.0), \JR::f32(1477.0), \JR::f32(393.0), \JR::f32(961.0), \JR::f32(961.0), \JR::f32(961.0), \JR::f32(961.0), \JR::f32(555.0), \JR::f32(1029.0), \JR::f32(1010.0), \JR::f32(1378.0), \JR::f32(952.0), \JR::f32(952.0), \JR::f32(952.0), \JR::f32(952.0), \JR::f32(463.0), \JR::f32(463.0), \JR::f32(926.0), \JR::f32(961.0), \JR::f32(491.0), \JR::f32(930.0), \JR::f32(457.0), \JR::f32(457.0), \JR::f32(644.0), \JR::f32(643.0), \JR::f32(326.0), \JR::f32(186.0), \JR::f32(1219.0), \JR::f32(241.0), \JR::f32(1599.0), \JR::f32(961.0), \JR::f32(302.0), \JR::f32(711.0), \JR::f32(961.0), \JR::f32(961.0), \JR::f32(710.0), \JR::f32(141.0), \JR::f32(1504.0), \JR::f32(1504.0), \JR::f32(1504.0), \JR::f32(1504.0), \JR::f32(1504.0), \JR::f32(1504.0), \JR::f32(1504.0), \JR::f32(1504.0)]);
        } else {
            $this->widthFloatArray = \JR::arr([\JR::f32(1504.0), \JR::f32(967.0), \JR::f32(527.0), \JR::f32(961.0), \JR::f32(957.0), \JR::f32(1087.0), \JR::f32(920.0), \JR::f32(954.0), \JR::f32(973.0), \JR::f32(961.0), \JR::f32(955.0), \JR::f32(1296.0), \JR::f32(1013.0), \JR::f32(1106.0), \JR::f32(1167.0), \JR::f32(815.0), \JR::f32(815.0), \JR::f32(1216.0), \JR::f32(1110.0), \JR::f32(170.0), \JR::f32(520.0), \JR::f32(1056.0), \JR::f32(815.0), \JR::f32(1448.0), \JR::f32(1142.0), \JR::f32(1345.0), \JR::f32(927.0), \JR::f32(1345.0), \JR::f32(1030.0), \JR::f32(920.0), \JR::f32(1096.0), \JR::f32(1119.0), \JR::f32(1219.0), \JR::f32(1841.0), \JR::f32(1166.0), \JR::f32(1147.0), \JR::f32(1005.0), \JR::f32(879.0), \JR::f32(965.0), \JR::f32(792.0), \JR::f32(964.0), \JR::f32(927.0), \JR::f32(753.0), \JR::f32(1034.0), \JR::f32(916.0), \JR::f32(196.0), \JR::f32(469.0), \JR::f32(877.0), \JR::f32(166.0), \JR::f32(1563.0), \JR::f32(916.0), \JR::f32(1007.0), \JR::f32(965.0), \JR::f32(964.0), \JR::f32(631.0), \JR::f32(777.0), \JR::f32(649.0), \JR::f32(917.0), \JR::f32(1026.0), \JR::f32(1548.0), \JR::f32(993.0), \JR::f32(1028.0), \JR::f32(795.0), \JR::f32(241.0), \JR::f32(798.0), \JR::f32(241.0), \JR::f32(905.0), \JR::f32(1477.0), \JR::f32(393.0), \JR::f32(961.0), \JR::f32(555.0), \JR::f32(1029.0), \JR::f32(1010.0), \JR::f32(1378.0), \JR::f32(952.0), \JR::f32(463.0), \JR::f32(463.0), \JR::f32(926.0), \JR::f32(961.0), \JR::f32(491.0), \JR::f32(930.0), \JR::f32(457.0), \JR::f32(457.0), \JR::f32(644.0), \JR::f32(643.0), \JR::f32(326.0), \JR::f32(186.0), \JR::f32(1219.0), \JR::f32(241.0), \JR::f32(1599.0), \JR::f32(961.0), \JR::f32(302.0), \JR::f32(711.0), \JR::f32(961.0), \JR::f32(961.0), \JR::f32(710.0), \JR::f32(141.0), \JR::f32(1504.0), \JR::f32(1504.0)]);
        }
        $this->widthScale = ((($this->scale == 2)) ? \JR::f32(1.2) : \JR::f32(1.0));
        return $this;
    }
    public function getFontBitmapGL_4($gl, $filename, $cellSize, $basicColor) {
        try {
            if ((\JR::same($this->fontImage, \org\allbinary\image\opengles\OpenGLESImage::$NULL_OPENGL_IMAGE))) {
                $canvasStrings = \org\allbinary\graphics\displayable\CanvasStrings::getInstance_0();
                $openGLCapabilities = \org\allbinary\graphics\opengles\OpenGLCapabilities::getInstance_0();
                if (($openGLCapabilities->isTextureSizeValid_1(1024) && ($this->scale == 2))) {
                    $FONT_ATLAS_1024 = '/font_1024.png';
                    $image = \javax\microedition\lcdui\Image::createImageFromInputStream_1(\org\allbinary\data\resource\ResourceUtil::getInstance_0()->getResourceAsStream_1($FONT_ATLAS_1024));
                    $image->setName_1($canvasStrings->FONT_ATLAS);
                    $this->fontImage = $this->preResourceImageUtil->encapsulate_1($image);
                } else if ($openGLCapabilities->isTextureSizeValid_1(512)) {
                    $FONT_ATLAS_512 = '/font_512.png';
                    $image = \javax\microedition\lcdui\Image::createImageFromInputStream_1(\org\allbinary\data\resource\ResourceUtil::getInstance_0()->getResourceAsStream_1($FONT_ATLAS_512));
                    $image->setName_1($canvasStrings->FONT_ATLAS);
                    $this->fontImage = $this->preResourceImageUtil->encapsulate_1($image);
                } else {
                    $FONT_ATLAS_512 = '/font_512.png';
                    $image = \javax\microedition\lcdui\Image::createImageFromInputStream_1(\org\allbinary\data\resource\ResourceUtil::getInstance_0()->getResourceAsStream_1($FONT_ATLAS_512));
                    $image->setName_1($canvasStrings->FONT_ATLAS);
                    $this->fontImage = $this->preResourceImageUtil->encapsulate_1($image);
                }
                return $this->fontImage;
            } else {
                return $this->fontImage;
            }
        } catch (\Throwable $jxN80068) {
            $jcN80068 = \JR::caught($jxN80068);
            if (($jcN80068 instanceof \java\lang\Exception)) {
                $e = $jcN80068;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            \org\allbinary\logic\communication\log\PreLogUtil::putOE_4($commonStrings->EXCEPTION, $this, $commonStrings->EXCEPTION, $e);
            throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
            } else {
                throw $jxN80068;
            }
        }
    }
    public function saveFontAtlasAsFile_0() {
        $image = $this->getFontBitmap_3(null, $this->cellSize, \org\allbinary\graphics\color\BasicColorFactory::getInstance_0()->WHITE);
        $imageLoader = (new \org\eclipse\swt\graphics\ImageLoader())->jinit_ImageLoader_0();
        $width = $image->getWidth_0();
        $height = $image->getHeight_0();
        $pixels = \JR::newArray(\JR::i32($width * $height), 0);
        $image->getRGB_7($pixels, 0, $width, 0, 0, $width, $height);
        $imageData = (new \org\eclipse\swt\graphics\ImageData())->jinit_ImageData_4($width, $height, 32, (new \org\eclipse\swt\graphics\PaletteData())->jinit_PaletteData_3(0xFF0000, 0xFF00, 0xFF));
        $index = 0;
        for (; ($index < \count($pixels)); $index = \JR::i32($index + 1)) {
            $pixels[$index] = ($pixels[$index] & 0xFFFFFF);
        }
        $row = 0;
        for (; ($row < $height); $row = \JR::i32($row + 1)) {
            $imageData->setPixels_5(0, $row, $width, $pixels, \JR::i32($row * $width));
        }
        $imageData->transparentPixel = $imageData->getPixel_2(0, 0);
        $imageLoader->data = \JR::arr([$imageData]);
        $imageLoader->save_2((\JR::s(\org\allbinary\string\CommonSeps::getInstance_0()->PERIOD) . \JR::s(\org\allbinary\graphics\displayable\CanvasStrings::getInstance_0()->FONT_ATLAS)), \org\eclipse\swt\SWT::$IMAGE_PNG);
    }
    public function getFontBitmap_3($filename, $cellSize, $basicColor) {
        $cellsPerRow2 = \JR::arith('MULTIPLY', $this->CELLS_PER_ROW, 2);
        $cellsPerRow3 = \JR::arith('MULTIPLY', $this->CELLS_PER_ROW, 3);
        $cellsPerRow4 = \JR::arith('MULTIPLY', $this->CELLS_PER_ROW, 4);
        $cellsPerRow5 = \JR::arith('MULTIPLY', $this->CELLS_PER_ROW, 5);
        $cellsPerRow6 = \JR::arith('MULTIPLY', $this->CELLS_PER_ROW, 6);
        $cellsPerRow7 = \JR::arith('MULTIPLY', $this->CELLS_PER_ROW, 7);
        $image = \javax\microedition\lcdui\Image::createImageWH_2($this->textureSize, $this->textureSize);
        $graphics = $image->getGraphics_0();
        $graphics->setColor_1($basicColor->intValue_0());
        $biggestHeight = 0;
        $bounds = (new \org\allbinary\graphics\Rectangle())->jinit_Rectangle_3(\org\allbinary\graphics\PointFactory::getInstance_0()->createXY_2(0, 0), $cellSize, $cellSize);
        $x = 0;
        $y = 0;
        $index = 0;
        for (; ($index < $this->size); $index = \JR::i32($index + 1)) {
            $this->characterArray[0] = \JV::charAt_1($this->pattern, $index);
            $this->_characterWidth[$index] = $bounds->getMaxX_0();
            if ((\JR::i32($bounds->getMaxY_0() - $bounds->getPoint_0()->getX_0()) > $biggestHeight)) {
                $biggestHeight = \JR::i32($bounds->getMaxY_0() - $bounds->getPoint_0()->getX_0());
            }
            $x = \JR::arith('MULTIPLY', (\JR::rem($index, $this->CELLS_PER_ROW)), $cellSize);
            $x = \JR::i32($x + (\JR::shr($cellSize, 1)));
            $x = \JR::i32($x - (\JR::shr($this->_characterWidth[$index], 1)));
            $y = \JR::i32(-(\JR::shr($cellSize, 1)));
            if (($index >= $this->CELLS_PER_ROW)) {
                $y = \JR::i32($y + $cellSize);
            }
            if (($index >= $cellsPerRow2)) {
                $y = \JR::i32($y + $cellSize);
            }
            if (($index >= $cellsPerRow3)) {
                $y = \JR::i32($y + $cellSize);
            }
            if (($index >= $cellsPerRow4)) {
                $y = \JR::i32($y + $cellSize);
            }
            if (($index >= $cellsPerRow5)) {
                $y = \JR::i32($y + $cellSize);
            }
            if (($index >= $cellsPerRow6)) {
                $y = \JR::i32($y + $cellSize);
            }
            if (($index >= $cellsPerRow7)) {
                $y = \JR::i32($y + $cellSize);
            }
            $y = \JR::i32($y + $cellSize);
            $y = \JR::i32($y - (\JR::shr($cellSize, 2)));
            $graphics->drawChar_4($this->characterArray[0], $x, $y, 0);
        }
        return $image;
    }
    public function getFontWidths_2($filename, $fontSize) {
        $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $index = 0;
        for (; ($index < $this->size); $index = \JR::i32($index + 1)) {
            $this->characterArray[0] = \JV::charAt_1($this->pattern, $index);
            if (($this->characterArray[0] == 32)) {
                $this->_characterWidth[$index] = (\JR::idiv($fontSize, 4));
            } else {
                $shortPatternIndex = \JV::indexOf_1($this->shortPattern, $this->characterArray[0]);
                $w = \JR::i32(\JR::d2i((\JR::f32(\JR::ddiv($this->widthFloatArray[$shortPatternIndex], 75.0)))) + 19);
                $this->_characterWidth[$index] = $w;
                if ((($this->characterArray[0] == 46) || ($this->characterArray[0] == 49))) {
                    $this->_characterWidth[$index] = \JR::arith('PLUS', $this->_characterWidth[$index], 4);
                }
                if ((($this->characterArray[0] >= 97) && ($this->characterArray[0] < 107))) {
                    $this->_characterWidth[$index] = \JR::arith('MINUS', $this->_characterWidth[$index], 2);
                }
                if ((($this->characterArray[0] >= 107) && ($this->characterArray[0] < 118))) {
                    $this->_characterWidth[$index] = \JR::arith('MINUS', $this->_characterWidth[$index], 4);
                }
                if ((($this->characterArray[0] >= 118) && ($this->characterArray[0] < 122))) {
                    $this->_characterWidth[$index] = \JR::arith('MINUS', $this->_characterWidth[$index], 8);
                }
                if (($this->characterArray[0] == 68)) {
                    $this->_characterWidth[$index] = \JR::arith('MINUS', $this->_characterWidth[$index], 4);
                }
                if ((($this->characterArray[0] >= 65) && ($this->characterArray[0] <= 90))) {
                    $this->_characterWidth[$index] = \JR::arith('MINUS', $this->_characterWidth[$index], 2);
                }
            }
            $this->_characterWidth[$index] = \JR::d2i((($this->_characterWidth[$index] * $this->widthScale)));
        }
        return $this->_characterWidth;
    }
}

\org\allbinary\emulator\device\TrueTypeFontUtil::jclinit();

