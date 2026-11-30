<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\draw;

class KeyValueDrawString extends \java\lang\Object_ implements \org\allbinary\graphics\font\UpdateMyFontInterface {
    public $myFontProcessor = null;
    public $LABEL = null;
    public $labelX = 0;
    public $valueX = 0;
    public $value = null;
    public static $jci_KeyValueDrawString = false;

    public static function jclinit() {
        if (self::$jci_KeyValueDrawString) {
            return;
        }
        self::$jci_KeyValueDrawString = true;
    }

    public function initFields_KeyValueDrawString() {
        $this->myFontProcessor = (new \org\allbinary\graphics\font\UpdateMyFontProcessor())->jinit_UpdateMyFontProcessor_1($this);
        $this->value = \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
        return $this;
    }
    public function jinit_KeyValueDrawString_2($label, $x) {
        $this->jinit_Object_0();
        $this->initFields_KeyValueDrawString();
        $this->LABEL = $label;
        $this->labelX = $x;
        return $this;
    }
    public function updateMeasurement_1($graphics) {
        $labelWidth = \JR::i32($graphics->getFont_0()->stringWidth_1($this->LABEL) - \JS::length_0($this->LABEL));
        $this->valueX = \JR::i32($labelWidth + $this->labelX);
        $this->myFontProcessor = \org\allbinary\graphics\font\MyFontProcessor::getInstance_0();
    }
    public function paint_2($graphics, $y) {
        $this->myFontProcessor->process_1($graphics);
        $graphics->drawString_4($this->LABEL, $this->labelX, $y, 0);
        $graphics->drawString_4($this->value, $this->valueX, $y, 0);
    }
    public function update_1($value) {
        $this->value = $value;
    }
}

\org\allbinary\graphics\draw\KeyValueDrawString::jclinit();

