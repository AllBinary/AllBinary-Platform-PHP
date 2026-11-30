<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\dhtml\html\input;

class HtmlValueInput extends \org\allbinary\logic\visual\dhtml\html\input\HtmlInput {
    public $value = null;
    public $VALUE = null;
    public static $jci_HtmlValueInput = false;

    public static function jclinit() {
        if (self::$jci_HtmlValueInput) {
            return;
        }
        self::$jci_HtmlValueInput = true;
    }

    public function initFields_HtmlValueInput() {
        $this->VALUE = 'VALUE';
        return $this;
    }
    public function jinit_HtmlValueInput_5($before, $type, $name, $value, $after) {
        $this->jinit_HtmlInput_4($before, $type, $name, $after);
        $this->initFields_HtmlValueInput();
        $stringUtil = \org\allbinary\logic\string\StringUtil::getInstance_0();
        $this->value = $stringUtil->EMPTY_STRING;
        $this->addAttribute_2($this->VALUE, $value);
        return $this;
    }
}

\org\allbinary\logic\visual\dhtml\html\input\HtmlValueInput::jclinit();

