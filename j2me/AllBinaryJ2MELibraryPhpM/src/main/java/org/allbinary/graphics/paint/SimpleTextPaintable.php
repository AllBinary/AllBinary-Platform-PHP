<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\paint;

class SimpleTextPaintable extends \org\allbinary\graphics\paint\Paintable implements \org\allbinary\graphics\font\UpdateMyFontInterface {
    public $displayInfoSingleton = null;
    public $updateMyFontProcessor = null;
    public $myFontProcessor = null;
    public $text = null;
    public $basicColor = null;
    public $topScoresWidth = 0;
    public $fontHeight = 0;
    public $anchor = 0;
    public static $jci_SimpleTextPaintable = false;

    public static function jclinit() {
        if (self::$jci_SimpleTextPaintable) {
            return;
        }
        self::$jci_SimpleTextPaintable = true;
    }

    public function initFields_SimpleTextPaintable() {
        $this->displayInfoSingleton = \org\allbinary\graphics\displayable\DisplayInfoSingleton::getInstance_0();
        $this->updateMyFontProcessor = (new \org\allbinary\graphics\font\UpdateMyFontProcessor())->jinit_UpdateMyFontProcessor_1($this);
        $this->myFontProcessor = $this->updateMyFontProcessor;
        $this->topScoresWidth = 0;
        $this->fontHeight = 0;
        $this->anchor = \org\allbinary\graphics\Anchor::$TOP_LEFT;
        return $this;
    }
    public function jinit_SimpleTextPaintable_2($text, $basicColor) {
        $this->jinit_Paintable_0();
        $this->initFields_SimpleTextPaintable();
        $this->text = $text;
        $this->basicColor = $basicColor;
        return $this;
    }
    public function updateMeasurement_1($graphics) {
        $font = $graphics->getFont_0();
        $this->topScoresWidth = (\JR::shr($font->stringWidth_1($this->text), 1));
        $this->fontHeight = $font->getHeight_0();
        $this->myFontProcessor = \org\allbinary\graphics\font\MyFontProcessor::getInstance_0();
    }
    public function paint_1($graphics) {
        $this->myFontProcessor->process_1($graphics);
        $width = $this->displayInfoSingleton->getLast_0()[$this->displayInfoSingleton->WIDTH];
        $graphics->setColor_1($this->getBasicColorP_0()->intValue_0());
        $graphics->drawString_4($this->text, \JR::i32((\JR::shr($width, 1)) - $this->topScoresWidth), $this->fontHeight, $this->anchor);
    }
    public function setBasicColorP_1($basicColor) {
        $this->basicColor = $basicColor;
    }
    public function getBasicColorP_0() {
        return $this->basicColor;
    }
    public function setText_1($text) {
        $this->text = $text;
        $this->myFontProcessor = $this->updateMyFontProcessor;
    }
    public function getText_0() {
        return $this->text;
    }
}

\org\allbinary\graphics\paint\SimpleTextPaintable::jclinit();

