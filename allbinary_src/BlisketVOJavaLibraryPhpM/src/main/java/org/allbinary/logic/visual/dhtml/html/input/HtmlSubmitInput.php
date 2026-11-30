<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\dhtml\html\input;

class HtmlSubmitInput extends \org\allbinary\logic\visual\dhtml\html\input\HtmlValueInput {
    public static $jci_HtmlSubmitInput = false;

    public static function jclinit() {
        if (self::$jci_HtmlSubmitInput) {
            return;
        }
        self::$jci_HtmlSubmitInput = true;
    }

    public function initFields_HtmlSubmitInput() {
        return $this;
    }
    public function jinit_HtmlSubmitInput_4($before, $name, $value, $after) {
        $this->jinit_HtmlValueInput_5($before, \org\allbinary\logic\visual\dhtml\html\input\HtmlInputData::getInstance_0()->SUBMIT, $name, $value, $after);
        $this->initFields_HtmlSubmitInput();
        return $this;
    }
}

\org\allbinary\logic\visual\dhtml\html\input\HtmlSubmitInput::jclinit();

