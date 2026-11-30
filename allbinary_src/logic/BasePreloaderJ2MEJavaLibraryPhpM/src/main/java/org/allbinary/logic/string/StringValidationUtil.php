<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\string;

class StringValidationUtil extends \java\lang\Object_ {
    public $stringUtil = null;
    public $tsUtil = null;
    public static $jci_StringValidationUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_StringValidationUtil) {
            return;
        }
        self::$jci_StringValidationUtil = true;
        self::$instance = (new \org\allbinary\logic\string\StringValidationUtil())->jinit_StringValidationUtil_0();
    }

    public function initFields_StringValidationUtil() {
        $this->stringUtil = \org\allbinary\logic\string\StringUtil::getInstance_0();
        $this->tsUtil = \org\allbinary\TsUtil::getInstance_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_StringValidationUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_StringValidationUtil();
        return $this;
    }
    public function containsSpaces_1($value) {
        if ((\JS::indexOf_1($value, 32) >= 0)) {
            return true;
        }
        return false;
    }
    public function isNumber_1($value) {
        $numberOfDecimalPoints = 0;
        $index = 0;
        for (; ($index < \JS::length_0($value)); $index = \JR::i32($index + 1)) {
            $digit = \JS::charAt_1($value, $index);
            if (((!$this->isNumberFromChar_1($digit)) && ($digit != 46))) {
                return false;
            }
            if (($digit == 46)) {
                $numberOfDecimalPoints = \JR::i32($numberOfDecimalPoints + 1);
                if (($numberOfDecimalPoints > 1)) {
                    return false;
                }
            }
        }
        return true;
    }
    public function isNumberFromChar_1($digit) {
        if ((((((((((($digit != 48) && ($digit != 49)) && ($digit != 50)) && ($digit != 51)) && ($digit != 52)) && ($digit != 53)) && ($digit != 54)) && ($digit != 55)) && ($digit != 56)) && ($digit != 57))) {
            return false;
        }
        return true;
    }
    public function isValidRequired_3($value, $min, $max) {
        if (((\JS::length_0($value) < $min) || (\JS::length_0($value) > $max))) {
            return false;
        }
        return true;
    }
    public function isValidRequiredNumber_3($value, $min, $max) {
        if ((($this->isEmpty_1($value) || (\JS::length_0($value) < $min)) || (\JS::length_0($value) > $max))) {
            return false;
        }
        if ((!$this->isNumber_1($value))) {
            return false;
        }
        return true;
    }
    public function isValidNotRequired_3($value, $min, $max) {
        if ((\JS::length_0($value) > 0)) {
            if (((\JS::length_0($value) < $min) || (\JS::length_0($value) > $max))) {
                return false;
            }
        }
        return true;
    }
    public function isValidNotRequiredNumber_3($value, $min, $max) {
        if ((\JS::length_0($value) > 0)) {
            if (((($this->tsUtil->compareTo_2($value, $this->stringUtil->NULL_STRING) == 0) || (\JS::length_0($value) < $min)) || (\JS::length_0($value) > $max))) {
                return false;
            }
            if ((!$this->isNumber_1($value))) {
                return false;
            }
        }
        return true;
    }
    public function isEmpty_1($string) {
        if ((($this->tsUtil->compareTo_2($string, $this->stringUtil->NULL_STRING) != 0) && ($this->tsUtil->compareTo_2($string, $this->stringUtil->EMPTY_STRING) != 0))) {
            return false;
        } else {
            return true;
        }
    }
}

\org\allbinary\logic\string\StringValidationUtil::jclinit();

