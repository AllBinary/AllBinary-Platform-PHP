<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\text;

class TextAnimation extends \org\allbinary\animation\IndexedAnimation implements \org\allbinary\graphics\font\UpdateMyFontInterface {
    public $updateMyFontProcessor = null;
    public $myFontProcessor = null;
    public $textArrayP = null;
    public $anchor = 0;
    public $fontHeight = 0;
    public $offsetY = 0;
    public $textChangeListener = null;
    public static $jci_TextAnimation = false;
    public static $fontTextureOffset = true;

    public static function jclinit() {
        if (self::$jci_TextAnimation) {
            return;
        }
        self::$jci_TextAnimation = true;
    }

    public function initFields_TextAnimation() {
        $this->updateMyFontProcessor = (new \org\allbinary\graphics\font\UpdateMyFontProcessor())->jinit_UpdateMyFontProcessor_1($this);
        $this->myFontProcessor = $this->updateMyFontProcessor;
        $this->textArrayP = \org\allbinary\logic\string\StringUtil::getInstance_0()->ONE_EMPTY_STRING_ARRAY;
        $this->anchor = \org\allbinary\graphics\Anchor::$TOP_LEFT;
        $this->fontHeight = 0;
        $this->offsetY = 0;
        $this->textChangeListener = \org\allbinary\animation\text\TextChangeListener::getInstance_0();
        return $this;
    }
    public static function isFontTextureOffset_0() {
        return self::$fontTextureOffset;
    }
    public static function setFontTextureOffset_1($fontTextureOffset) {
        self::$fontTextureOffset = $fontTextureOffset;
    }
    public function jinit_TextAnimation_2($text, $animationBehavior) {
        $this->jinit_IndexedAnimation_1($animationBehavior);
        $this->initFields_TextAnimation();
        $this->setText_1($text);
        return $this;
    }
    public function updateMeasurement_1($graphics) {
        $font = $graphics->getFont_0();
        $this->fontHeight = $font->getHeight_0();
        $adjustedFontHeight = \JR::d2i((-((((float) ($this->fontHeight)) * 2.00))));
        $this->offsetY = ((self::$fontTextureOffset && \org\allbinary\graphics\threed\SWTJOGLProcessor::getInstance_0()->isJOGL_0()) ? $adjustedFontHeight : 0);
        $this->textChangeListener->onMeasure_0();
        $this->textChangeListener = \org\allbinary\animation\text\TextChangeListener::getInstance_0();
        $this->myFontProcessor = \org\allbinary\graphics\font\MyFontProcessor::getInstance_0();
    }
    public function nextFrame_0() {
    }
    public function paintXY_3($graphics, $x, $y) {
        $this->myFontProcessor->process_1($graphics);
        $this->paintXYNoUpdate_3($graphics, $x, $y);
    }
    public function paintXYNoUpdate_3($graphics, $x, $y) {
        $this->basicSetColorUtil->setBasicColorP3_3($graphics, $this->getBasicColorP_0(), $this->getColor_0());
        $size = \count($this->textArrayP);
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $graphics->drawString_4($this->textArrayP[$index], $x, \JR::i32(\JR::i32($y + $this->offsetY) + (\JR::i32($index * $this->fontHeight))), $this->anchor);
        }
    }
    public function setTextWithOnMeasure_2($text, $textChangeListener) {
        $this->setText_1($text);
        $this->textChangeListener = $textChangeListener;
    }
    public function setText_1($text) {
        $list = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        if ((\JS::length_0($text) > 0)) {
            $index = 0;
            $startIndex = 0;
            $endIndex = 0;
            while (($index >= 0)) {
                $startIndex = $index;
                $index = \JS::indexOf_2($text, 10, $startIndex);
                $endIndex = $index;
                if (($index < 0)) {
                    $endIndex = \JS::length_0($text);
                }
                $list->add_1(\JS::substring_2($text, $startIndex, $endIndex));
                if (($index < 0)) {
                    break;
                }
                $index = \JR::i32($index + 1);
            }
        }
        if (($list->size_0() > 0)) {
            $textArray = \JR::newArray($list->size_0(), null);
            $size = $list->size_0();
            $index = 0;
            for (; ($index < $size); $index = \JR::i32($index + 1)) {
                $textArray[$index] = $list->get_1($index);
            }
            $this->textArrayP = $textArray;
        } else {
            $this->textArrayP = \org\allbinary\logic\string\StringUtil::getInstance_0()->ONE_EMPTY_STRING_ARRAY;
        }
        $this->myFontProcessor = $this->updateMyFontProcessor;
    }
    public function getTextArray_0() {
        return $this->textArrayP;
    }
    public function getFontHeight_0() {
        return $this->fontHeight;
    }
}

\org\allbinary\animation\text\TextAnimation::jclinit();

