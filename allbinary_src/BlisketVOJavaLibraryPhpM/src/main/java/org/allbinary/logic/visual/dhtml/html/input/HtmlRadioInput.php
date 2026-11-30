<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\dhtml\html\input;

class HtmlRadioInput extends \org\allbinary\logic\visual\dhtml\html\input\HtmlValueInput {
    public $CHECKED = null;
    public static $jci_HtmlRadioInput = false;

    public static function jclinit() {
        if (self::$jci_HtmlRadioInput) {
            return;
        }
        self::$jci_HtmlRadioInput = true;
    }

    public function initFields_HtmlRadioInput() {
        $this->CHECKED = 'checked';
        return $this;
    }
    public function jinit_HtmlRadioInput_4($before, $name, $value, $after) {
        $this->jinit_HtmlValueInput_5($before, \org\allbinary\logic\visual\dhtml\html\input\HtmlInputData::getInstance_0()->RADIO, $name, $value, $after);
        $this->initFields_HtmlRadioInput();
        return $this;
    }
    public function setSelected_0() {
        parent::addAttribute_2($this->CHECKED, \org\allbinary\logic\java\bool\BooleanFactory::getInstance_0()->TRUE_STRING);
    }
}

\org\allbinary\logic\visual\dhtml\html\input\HtmlRadioInput::jclinit();

