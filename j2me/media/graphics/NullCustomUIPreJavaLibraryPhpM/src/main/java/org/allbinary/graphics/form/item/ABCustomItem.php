<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\form\item;

class ABCustomItem extends \java\lang\Object_ {
    public static $jci_ABCustomItem = false;
    public static $NULL_CUSTOM_ITEM = null;

    public static function jclinit() {
        if (self::$jci_ABCustomItem) {
            return;
        }
        self::$jci_ABCustomItem = true;
        self::$NULL_CUSTOM_ITEM = \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT;
    }

    public function initFields_ABCustomItem() {
        return $this;
    }
    public static function getNullInstance_0() {
        if ((\JR::same(self::$NULL_CUSTOM_ITEM, \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT))) {
            self::$NULL_CUSTOM_ITEM = (new \org\allbinary\graphics\form\item\ABCustomItem())->jinit_ABCustomItem_3(\org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, \org\allbinary\graphics\color\BasicColorFactory::getInstance_0()->BLACK, \org\allbinary\graphics\color\BasicColorFactory::getInstance_0()->WHITE);
        }
        return self::$NULL_CUSTOM_ITEM;
    }
    public function jinit_ABCustomItem_3($label, $backgroundBasicColor, $foregroundBasicColor) {
        $this->jinit_Object_0();
        $this->initFields_ABCustomItem();
        return $this;
    }
    public function setOwner_1($owner) {
    }
    public function paintXY_3($graphics, $x, $y) {
    }
    public function paintUnselected_3($graphics, $x, $y) {
    }
    public function isFocusable_0() {
        return false;
    }
    public function getLabel_0() {
        return \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
    }
    public function setLabel_1($label) {
    }
    public function getHeight_0() {
        return 0;
    }
    public function setHeight_1($height) {
    }
    public function getValue_0() {
        return \JR::f32(0.0);
    }
    public function setValue_1($value) {
    }
    public function getMinimumWidth_0() {
        return 0;
    }
    public function getMinimumHeight_0() {
        return 0;
    }
    public function preMeasurement_1($graphics) {
    }
}

\org\allbinary\graphics\form\item\ABCustomItem::jclinit();

