<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\dhtml\html\input;

class HtmlLengthInput extends \org\allbinary\logic\visual\dhtml\html\input\HtmlValueInput {
    public $MAXLENGTH = null;
    public $SIZE = null;
    public $length = null;
    public $size = null;
    public static $jci_HtmlLengthInput = false;

    public static function jclinit() {
        if (self::$jci_HtmlLengthInput) {
            return;
        }
        self::$jci_HtmlLengthInput = true;
    }

    public function initFields_HtmlLengthInput() {
        $this->MAXLENGTH = 'MAXLENGTH';
        $this->SIZE = 'SIZE';
        return $this;
    }
    public function jinit_HtmlLengthInput_5($before, $type, $name, $value, $after) {
        $this->jinit_HtmlValueInput_5($before, $type, $name, $value, $after);
        $this->initFields_HtmlLengthInput();
        return $this;
    }
    public function setMaxLength_1($length) {
        \count($this) = \JR::newString(\JN::toString_0($length));
        $this->addAttribute_2($this->MAXLENGTH, \count($this));
    }
    public function setSize_1($size) {
        $this->size = \JR::newString(\JN::toString_0($size));
        $this->addAttribute_2($this->MAXLENGTH, $this->size);
    }
}

\org\allbinary\logic\visual\dhtml\html\input\HtmlLengthInput::jclinit();

