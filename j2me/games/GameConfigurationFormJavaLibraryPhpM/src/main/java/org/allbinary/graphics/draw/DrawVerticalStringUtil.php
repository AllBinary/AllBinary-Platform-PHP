<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\draw;

class DrawVerticalStringUtil extends \java\lang\Object_ {
    public $EMPTY_STRING = null;
    public $anchor = 0;
    public $charHeight = 0;
    public $offsetY = 0;
    public $offsetXArray = null;
    public static $jci_DrawVerticalStringUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_DrawVerticalStringUtil) {
            return;
        }
        self::$jci_DrawVerticalStringUtil = true;
        self::$instance = (new \org\allbinary\graphics\draw\DrawVerticalStringUtil())->jinit_DrawVerticalStringUtil_0();
    }

    public function initFields_DrawVerticalStringUtil() {
        $this->EMPTY_STRING = \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
        $this->anchor = \org\allbinary\graphics\Anchor::$TOP_LEFT;
        $this->offsetXArray = \org\allbinary\logic\NullUtil::getInstance_0()->NULL_INT_ARRAY;
        return $this;
    }

    public function jinit_DrawVerticalStringUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_DrawVerticalStringUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function updateMeasurement_2($graphics, $string) {
        $openGLFeatureUtil = \org\allbinary\graphics\opengles\OpenGLFeatureUtil::getInstance_0();
        $font = $graphics->getFont_0();
        $this->charHeight = $font->getHeight_0();
        $this->offsetY = 0;
        $isExact = (!\org\allbinary\animation\text\TextAnimation::isFontTextureOffset_0());
        if ($isExact) {
        } else if (\org\allbinary\J2MEUtil::isHTML_0()) {
            $this->charHeight = \JR::i32($this->charHeight + 1);
        } else if ($openGLFeatureUtil->isAnyThreed_0()) {
            $this->charHeight = \JR::i32($this->charHeight + 2);
            if (\org\allbinary\AndroidUtil::isAndroid_0()) {
            } else {
                $this->offsetY = \JR::i32(2 + (\JR::idiv(\JR::i32($this->charHeight * 2), 3)));
            }
        }
        $size = \JS::length_0($string);
        $aChar = 0;
        $offsetXArray = \JR::newArray($size, 0);
        $index = \JR::i32($size - 1);
        for (; ($index >= 0); $index = \JR::i32($index - 1)) {
            $aChar = \JS::charAt_1($string, $index);
            if ($isExact) {
                $offsetXArray[$index] = \JR::i32(-(\JR::shr($font->charWidth_1($aChar), 1)));
            } else if ($openGLFeatureUtil->isAnyThreed_0()) {
                $offsetXArray[$index] = \JR::idiv($font->charWidth_1($aChar), 2);
            }
        }
        $this->offsetXArray = $offsetXArray;
    }
    public function paintVerticle_5($graphics, $string, $x, $y, $anchor) {
        $size = \JS::length_0($string);
        $aChar = 0;
        $index = \JR::i32($size - 1);
        for (; ($index >= 0); $index = \JR::i32($index - 1)) {
            $aChar = \JS::charAt_1($string, $index);
            $graphics->drawChar_4($aChar, \JR::i32($x + $this->offsetXArray[$index]), \JR::i32(\JR::i32($y + (\JR::i32($this->charHeight * $index))) + $this->offsetY), $anchor);
        }
    }
    public function drawCenterString_6($graphics, $string, $offset, $length, $x, $y) {
        $width = (\JR::shr($graphics->getFont_0()->substringWidth_3($string, $offset, $length), 1));
        try {
            $graphics->drawSubstring_6($string, $offset, $length, \JR::i32($x - $width), $y, $this->anchor);
        } catch (\Throwable $jxN71691) {
            $jcN71691 = \JR::caught($jxN71691);
            if (($jcN71691 instanceof \java\lang\Exception)) {
                $e = $jcN71691;
            \org\allbinary\logic\communication\log\PreLogUtil::put_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('Exception: stringLength: ')->appendint_1(\JS::length_0($string))->append_1(' offset: ')->appendint_1($offset)->append_1(' currentLength: ')->appendint_1($length)->toString_0(), $this, 'drawCenterString');
            } else {
                throw $jxN71691;
            }
        }
    }
    public function drawCenterStrings_5($graphics, $stringArray, $maxWidth, $x, $y) {
        $extraLines = 0;
        $index = 0;
        for (; ($index < \count($stringArray)); $index = \JR::i32($index + 1)) {
            $string = $stringArray[$index];
            if (($string !== $this->EMPTY_STRING)) {
                $width = $graphics->getFont_0()->stringWidth_1($string);
                $minTotalLines = 1;
                if (($width > $maxWidth)) {
                    $minTotalLines = \JR::i32((\JR::idiv($width, $maxWidth)) + 1);
                }
                $linePortion = \JR::idiv(\JS::length_0($string), $minTotalLines);
                $offset = 0;
                $currentLength = $linePortion;
                $size = \JS::length_0($string);
                while (($offset < $size)) {
                    if ((\JR::i32($offset + $currentLength) > $size)) {
                        $currentLength = \JR::i32($size - $offset);
                    }
                    if ((\JR::i32($offset + $currentLength) != $size)) {
                        while ((($currentLength > 0) && (\JS::charAt_1($stringArray[$index], \JR::i32($offset + $currentLength)) != 32))) {
                            $currentLength = \JR::i32($currentLength - 1);
                        }
                        if (($currentLength <= 4)) {
                            $currentLength = $linePortion;
                        }
                    }
                    $this->drawCenterString_6($graphics, $string, $offset, $currentLength, $x, \JR::i32($y + (\JR::i32((\JR::i32($index + \JR::postInc($extraLines, +1, 'INT'))) * $this->charHeight))));
                    $offset = \JR::i32($offset + $currentLength);
                    $currentLength = $linePortion;
                }
                $extraLines = \JR::i32($extraLines - 1);
            }
        }
    }
}

\org\allbinary\graphics\draw\DrawVerticalStringUtil::jclinit();

