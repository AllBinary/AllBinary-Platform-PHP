<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\dhtml\html\input;

class HtmlPasswordInput extends \org\allbinary\logic\visual\dhtml\html\input\HtmlLengthInput {
    public static $jci_HtmlPasswordInput = false;

    public static function jclinit() {
        if (self::$jci_HtmlPasswordInput) {
            return;
        }
        self::$jci_HtmlPasswordInput = true;
    }

    public function initFields_HtmlPasswordInput() {
        return $this;
    }
    public function jinit_HtmlPasswordInput_4($before, $name, $value, $after) {
        $this->jinit_HtmlLengthInput_5($before, \org\allbinary\logic\visual\dhtml\html\input\HtmlInputData::getInstance_0()->PASSWORD, $name, $value, $after);
        $this->initFields_HtmlPasswordInput();
        $this->setSize_1(\JR::box('Integer', 32));
        $this->setMaxLength_1(\JR::box('Integer', 128));
        return $this;
    }
}

\org\allbinary\logic\visual\dhtml\html\input\HtmlPasswordInput::jclinit();

