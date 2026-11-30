<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\dhtml\html\input;

class HtmlTextInput extends \org\allbinary\logic\visual\dhtml\html\input\HtmlLengthInput {
    public static $jci_HtmlTextInput = false;

    public static function jclinit() {
        if (self::$jci_HtmlTextInput) {
            return;
        }
        self::$jci_HtmlTextInput = true;
    }

    public function initFields_HtmlTextInput() {
        return $this;
    }
    public function jinit_HtmlTextInput_4($before, $name, $value, $after) {
        $this->jinit_HtmlLengthInput_5($before, \org\allbinary\logic\visual\dhtml\html\input\HtmlInputData::getInstance_0()->TEXT, $name, $value, $after);
        $this->initFields_HtmlTextInput();
        $this->setSize_1(\JR::box('Integer', 19));
        $this->setMaxLength_1(\JR::box('Integer', 60));
        return $this;
    }
}

\org\allbinary\logic\visual\dhtml\html\input\HtmlTextInput::jclinit();

