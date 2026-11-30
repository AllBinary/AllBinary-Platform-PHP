<?php
// Generated Code Do Not Modify
namespace org\allbinary\emulator\device;

class TrueTypeFontUtil extends \org\allbinary\emulator\device\TrueTypeFontUtilBase {
    public $logUtil = null;
    public $preResourceImageUtil = null;
    public $realFontSize = 0;
    public $fontImage = null;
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
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->preResourceImageUtil = \org\allbinary\image\PreResourceImageUtil::getInstance_0();
        $this->realFontSize = 18;
        $this->fontImage = \org\allbinary\image\opengles\OpenGLESImage::$NULL_OPENGL_IMAGE;
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_TrueTypeFontUtil_0() {
        $this->jinit_TrueTypeFontUtilBase_1(1);
        $this->initFields_TrueTypeFontUtil();
        return $this;
    }
    public function saveFontAtlasAsFile_0() {
        try {
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $file = \org\allbinary\data\resource\ResourceUtil::getInstance_0()->getContext_0()->getFilesDir_0();
            $path = (\JR::str($file->getAbsolutePath_0()) . \JR::s(\org\allbinary\graphics\displayable\CanvasStrings::getInstance_0()->FONT_ATLAS));
            $this->logUtil->putF_3($path, $this, $commonStrings->CONSTRUCTOR);
            $fos = (new \java\io\FileOutputStream())->jinit_FileOutputStream_1($path);
            $bitmap = ($this->fontImage->openGLBitmap->getImage_0())->getBitmap_0();
            $bitmap->compress_3(\android\graphics\Bitmap::$CompressFormat->PNG, 100, $fos);
        } catch (\Throwable $jxN82869) {
            $jcN82869 = \JR::caught($jxN82869);
            if (($jcN82869 instanceof \java\lang\Exception)) {
                $e = $jcN82869;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            \org\allbinary\logic\communication\log\PreLogUtil::putOE_4($commonStrings->EXCEPTION, $this, $commonStrings->EXCEPTION, $e);
            } else {
                throw $jxN82869;
            }
        }
    }
    public function getFontBitmapGL_4($gl, $filename, $cellSize, $basicColor) {
        if ((\JR::same($this->fontImage, \org\allbinary\image\opengles\OpenGLESImage::$NULL_OPENGL_IMAGE))) {
            $cellsPerRow2 = \JR::arith('MULTIPLY', $this->CELLS_PER_ROW, 2);
            $cellsPerRow3 = \JR::arith('MULTIPLY', $this->CELLS_PER_ROW, 3);
            $cellsPerRow4 = \JR::arith('MULTIPLY', $this->CELLS_PER_ROW, 4);
            $cellsPerRow5 = \JR::arith('MULTIPLY', $this->CELLS_PER_ROW, 5);
            $cellsPerRow6 = \JR::arith('MULTIPLY', $this->CELLS_PER_ROW, 6);
            $cellsPerRow7 = \JR::arith('MULTIPLY', $this->CELLS_PER_ROW, 7);
            $typeface = \android\graphics\Typeface::$DEFAULT;
            $textureSize = $this->getAsTextureSize_1(\JR::arith('MULTIPLY', $this->CELLS_PER_ROW, $cellSize));
            $bitmap = \android\graphics\Bitmap::createBitmap_3($textureSize, $textureSize, \android\graphics\Bitmap::$Config->ARGB_8888);
            $canvas = (new \android\graphics\Canvas())->jinit_Canvas_1($bitmap);
            $paint = (new \android\graphics\Paint())->jinit_Paint_0();
            $paint->setTypeface_1($typeface);
            $paint->setTextSize_1(\JR::f32($this->realFontSize));
            $paint->setAlpha_1($basicColor->alpha);
            $paint->setColor_1($basicColor->intValue_0());
            $biggestHeight = 0;
            $bounds = (new \android\graphics\Rect())->jinit_Rect_0();
            $x = 0;
            $y = 0;
            $index = 0;
            for (; ($index < $this->size); $index = \JR::i32($index + 1)) {
                $this->characterArray[0] = \JV::charAt_1($this->pattern, $index);
                $paint->getTextBounds_4($this->characterArray, 0, 1, $bounds);
                $this->_characterWidth[$index] = $bounds->right;
                if ((\JR::arith('MINUS', $bounds->bottom, $bounds->top) > $biggestHeight)) {
                    $biggestHeight = \JR::arith('MINUS', $bounds->bottom, $bounds->top);
                }
                $x = \JR::arith('MULTIPLY', (\JR::rem($index, $this->CELLS_PER_ROW)), $cellSize);
                $x = \JR::i32($x + (\JR::shr($cellSize, 1)));
                $x = \JR::i32($x - (\JR::shr($this->_characterWidth[$index], 1)));
                $y = 0;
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
                $canvas->drawText_6($this->characterArray, 0, 1, \JR::f32(\JR::f32($x) - 3.0), \JR::f32(\JR::f32($y) - 6.0), $paint);
            }
            $canvas->save_0();
            $image = \org\microemu\android\device\AndroidImmutableImage::create_1($bitmap);
            $this->fontImage = $this->preResourceImageUtil->encapsulate_1($image);
            return $this->fontImage;
        } else {
            return $this->fontImage;
        }
    }
    public function getFontWidths_2($filename, $fontSize) {
        $typeface = \android\graphics\Typeface::$DEFAULT;
        $paint = (new \android\graphics\Paint())->jinit_Paint_0();
        $paint->setTypeface_1($typeface);
        $paint->setTextSize_1(\JR::f32($fontSize));
        $paint->setARGB_4(255, 255, 255, 255);
        $bounds = (new \android\graphics\Rect())->jinit_Rect_0();
        $index = 0;
        for (; ($index < $this->size); $index = \JR::i32($index + 1)) {
            $this->characterArray[0] = \JV::charAt_1($this->pattern, $index);
            $paint->getTextBounds_4($this->characterArray, 0, 1, $bounds);
            if (($index < $this->lastCapIndex)) {
                if (($this->characterArray[0] == 49)) {
                    $this->_characterWidth[$index] = \JR::arith('PLUS', $bounds->right, 3);
                } else if (((((((($this->characterArray[0] == 74) || ($this->characterArray[0] == 86)) || ($this->characterArray[0] == 50)) || ($this->characterArray[0] == 57)) || ($this->characterArray[0] == 73)) || ($this->characterArray[0] == 78)) || ($this->characterArray[0] == 85))) {
                    $this->_characterWidth[$index] = \JR::arith('PLUS', $bounds->right, 1);
                } else if ((((($this->characterArray[0] == 52) || ($this->characterArray[0] == 67)) || ($this->characterArray[0] == 69)) || ($this->characterArray[0] == 79))) {
                    $this->_characterWidth[$index] = \JR::arith('MINUS', $bounds->right, 2);
                } else if ((((((($this->characterArray[0] == 66) || ($this->characterArray[0] == 68)) || ($this->characterArray[0] == 71)) || ($this->characterArray[0] == 72)) || ($this->characterArray[0] == 84)) || ($this->characterArray[0] == 87))) {
                    $this->_characterWidth[$index] = \JR::arith('MINUS', $bounds->right, 3);
                } else if (((($this->characterArray[0] == 65) || ($this->characterArray[0] == 81)) || ($this->characterArray[0] == 82))) {
                    $this->_characterWidth[$index] = \JR::arith('MINUS', $bounds->right, 5);
                } else if (($this->characterArray[0] == 77)) {
                    $this->_characterWidth[$index] = \JR::arith('MINUS', $bounds->right, 6);
                } else if (($this->characterArray[0] == 109)) {
                    $this->_characterWidth[$index] = \JR::arith('MINUS', $bounds->right, 8);
                } else {
                    $this->_characterWidth[$index] = $bounds->right;
                }
            } else {
                if (($this->characterArray[0] == 32)) {
                    $this->_characterWidth[$index] = \JR::arith('PLUS', $bounds->right, 10);
                } else if ((((((($this->characterArray[0] == 108) || ($this->characterArray[0] == 105)) || ($this->characterArray[0] == 106)) || ($this->characterArray[0] == 46)) || ($this->characterArray[0] == 33)) || ($this->characterArray[0] == 124))) {
                    $this->_characterWidth[$index] = \JR::arith('PLUS', $bounds->right, 6);
                } else if ((((($this->characterArray[0] == 102) || ($this->characterArray[0] == 116)) || ($this->characterArray[0] == 117)) || ($this->characterArray[0] == 118))) {
                    $this->_characterWidth[$index] = \JR::arith('PLUS', $bounds->right, 1);
                } else if (($this->characterArray[0] == 114)) {
                    $this->_characterWidth[$index] = \JR::arith('PLUS', $bounds->right, 2);
                } else if ((((($this->characterArray[0] == 97) || ($this->characterArray[0] == 98)) || ($this->characterArray[0] == 103)) || ($this->characterArray[0] == 117))) {
                    $this->_characterWidth[$index] = \JR::arith('MINUS', $bounds->right, 1);
                } else if ((($this->characterArray[0] == 111) || ($this->characterArray[0] == 101))) {
                    $this->_characterWidth[$index] = \JR::arith('MINUS', $bounds->right, 2);
                } else if (($this->characterArray[0] == 109)) {
                    $this->_characterWidth[$index] = \JR::arith('MINUS', $bounds->right, 7);
                } else {
                    $this->_characterWidth[$index] = $bounds->right;
                }
            }
        }
        $this->_characterWidth[0] = \JR::i32((\JR::shr($fontSize, 1)) - 2);
        return $this->_characterWidth;
    }
}

\org\allbinary\emulator\device\TrueTypeFontUtil::jclinit();

