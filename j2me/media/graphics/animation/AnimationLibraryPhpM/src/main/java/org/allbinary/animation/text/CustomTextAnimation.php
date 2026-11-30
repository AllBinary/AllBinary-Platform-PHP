<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\text;

class CustomTextAnimation extends \org\allbinary\animation\text\TextAnimation implements \org\allbinary\animation\text\TextInterface {
    public $fontDebugFactory = null;
    public $fontSize = 0;
    public $font = null;
    public $lastText = null;
    public $hasChanged = false;
    public $textWidth = 0;
    public static $jci_CustomTextAnimation = false;

    public static function jclinit() {
        if (self::$jci_CustomTextAnimation) {
            return;
        }
        self::$jci_CustomTextAnimation = true;
    }

    public function initFields_CustomTextAnimation() {
        $this->fontDebugFactory = \org\allbinary\graphics\font\FontDebugFactory::getInstance_0();
        $this->lastText = \org\allbinary\logic\string\StringUtil::getInstance_0()->INIT_STRING;
        $this->hasChanged = true;
        return $this;
    }
    public function jinit_CustomTextAnimation_3($text, $fontSize, $animationBehavior) {
        $this->jinit_TextAnimation_2($text, $animationBehavior);
        $this->initFields_CustomTextAnimation();
        $this->fontSize = $fontSize;
        $this->font = \javax\microedition\lcdui\Font::getFont_3(\javax\microedition\lcdui\Font::$FACE_SYSTEM, \javax\microedition\lcdui\Font::$STYLE_PLAIN, $fontSize);
        return $this;
    }
    public function paintXY_3($graphics, $x, $y) {
        $this->myFontProcessor->process_1($graphics);
        $existingFont = $graphics->getFont_0();
        $this->fontDebugFactory->setFont_2($this->font, $graphics);
        parent::paintXYNoUpdate_3($graphics, $x, $y);
        $this->fontDebugFactory->setFont_2($existingFont, $graphics);
    }
    public function setScale_2($scaleX, $scaleY) {
        if (($scaleX != $scaleY)) {
            throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
        }
        $this->hasChanged = true;
        $this->font = \javax\microedition\lcdui\Font::getFont_3(\javax\microedition\lcdui\Font::$FACE_SYSTEM, \javax\microedition\lcdui\Font::$STYLE_PLAIN, \JR::d2i((\JR::f32(\JR::f32($this->fontSize) * $scaleX))));
    }
    public function setTextWithOnMeasure_2($text, $textChangeListener) {
        parent::setTextWithOnMeasure_2($text, $textChangeListener);
    }
    public function setText_1($text) {
        if (($this->lastText !== $text)) {
            $this->hasChanged = true;
            $this->lastText = $text;
            parent::setText_1($text);
        }
    }
    public function getText_0() {
        return $this->lastText;
    }
    public function getWidth_0() {
        if ($this->hasChanged) {
            $this->textWidth = $this->font->stringWidth_1($this->textArrayP[0]);
            $this->hasChanged = false;
        }
        return $this->textWidth;
    }
    public function getFontHeight_0() {
        return $this->font->getHeight_0();
    }
}

\org\allbinary\animation\text\CustomTextAnimation::jclinit();

