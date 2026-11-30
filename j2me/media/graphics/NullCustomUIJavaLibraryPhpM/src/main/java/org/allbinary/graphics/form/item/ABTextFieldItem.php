<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\form\item;

class ABTextFieldItem extends \org\allbinary\graphics\form\item\ABTextItem {
    public $font = null;
    public static $jci_ABTextFieldItem = false;

    public static function jclinit() {
        if (self::$jci_ABTextFieldItem) {
            return;
        }
        self::$jci_ABTextFieldItem = true;
    }

    public function initFields_ABTextFieldItem() {
        return $this;
    }
    public function jinit_ABTextFieldItem_10($canvas, $visitor, $label, $value, $maxSize, $layout, $altText, $font, $backgroundBasicColor, $foregroundBasicColor) {
        $this->jinit_ABTextItem_5($label, $layout, $altText, $backgroundBasicColor, $foregroundBasicColor);
        $this->initFields_ABTextFieldItem();
        $this->font = $font;
        return $this;
    }
    public function getLabel_0() {
        return \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
    }
    public function setLabel_1($label) {
    }
    public function getString_0() {
        return \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
    }
    public function setString_1($string) {
    }
    public function setFocus_1($state) {
    }
    public function getFontHeight_0() {
        return $this->font->getHeight_0();
    }
    public function setBackgroundBasicColorP_1($basicColor) {
    }
    public function setForegroundBasicColorP_1($basicColor) {
    }
}

\org\allbinary\graphics\form\item\ABTextFieldItem::jclinit();

