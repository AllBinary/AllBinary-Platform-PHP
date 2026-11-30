<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\form\item\validation;

class TextFieldItemValidator extends \org\allbinary\logic\control\validate\ValidatorBase {
    public $textFieldItem = null;
    public $min = 0;
    public $max = 0;
    public $allowOnEmpty = false;
    public static $jci_TextFieldItemValidator = false;

    public static function jclinit() {
        if (self::$jci_TextFieldItemValidator) {
            return;
        }
        self::$jci_TextFieldItemValidator = true;
    }

    public function initFields_TextFieldItemValidator() {
        return $this;
    }
    public function jinit_TextFieldItemValidator_4($textFieldItem, $min, $max, $allowOnEmpty) {
        $this->jinit_ValidatorBase_0();
        $this->initFields_TextFieldItemValidator();
        $this->textFieldItem = $textFieldItem;
        $this->min = $min;
        $this->max = $max;
        $this->allowOnEmpty = $allowOnEmpty;
        return $this;
    }
    public function isValid_0() {
        $booleanFactory = \org\allbinary\logic\java\bool\BooleanFactory::getInstance_0();
        $result = $booleanFactory->TRUE;
        $string = $this->textFieldItem->getString_0();
        $textLength = \JS::length_0($string);
        if ((((($textLength == 0) && $this->allowOnEmpty)) || (($textLength > $this->min) && ($textLength < $this->max)))) {
        } else {
            if (($textLength < $this->min)) {
                $result = $booleanFactory->FALSE;
            } else if (($textLength > $this->max)) {
                $result = $booleanFactory->FALSE;
            }
        }
        return $result;
    }
    public function toList_0() {
        $list = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $string = $this->textFieldItem->getString_0();
        $textLength = \JS::length_0($string);
        if ((($textLength > $this->min) && ($textLength < $this->max))) {
        } else {
            $label = $this->textFieldItem->getLabel_0();
            $name = \JS::substring_2($label, 0, \JR::i32(\JS::length_0($label) - 2));
            if (($textLength < $this->min)) {
                $list->add_1((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($name)->append_1(' is to short')->toString_0());
            } else if (($textLength > $this->max)) {
                $list->add_1((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($name)->append_1(' is to long')->toString_0());
            }
        }
        return $list;
    }
}

\org\allbinary\graphics\form\item\validation\TextFieldItemValidator::jclinit();

