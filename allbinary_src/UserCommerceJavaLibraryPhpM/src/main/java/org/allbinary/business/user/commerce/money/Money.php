<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\commerce\money;

class Money extends \java\lang\Object_ {
    public $units = null;
    public $DEFAULT_CURRENCY = null;
    public static $jci_Money = false;

    public static function jclinit() {
        if (self::$jci_Money) {
            return;
        }
        self::$jci_Money = true;
    }

    public function initFields_Money() {
        $this->DEFAULT_CURRENCY = 'USD';
        return $this;
    }
    public function jinit_Money_1_Money($money) {
        $this->jinit_Object_0();
        $this->initFields_Money();
        $this->units = \JR::box('Long', $money->getUnits_0());
        return $this;
    }
    public function jinit_Money_0() {
        $this->jinit_Object_0();
        $this->initFields_Money();
        $this->units = \JR::box('Long', 0);
        return $this;
    }
    public function jinit_Money_1_String($usDollarStr) {
        $this->jinit_Object_0();
        $this->initFields_Money();
        if ((($usDollarStr !== null) && \org\allbinary\logic\string\StringValidationUtil::getInstance_0()->isNumber_1($usDollarStr))) {
            $this->units = \JR::box('Long', $this->convertUsdToUnits_1($usDollarStr));
        }
        return $this;
    }
    public function jinit_Money_1_long($units) {
        $this->jinit_Object_0();
        $this->initFields_Money();
        $this->units = \JR::box('Long', $units);
        return $this;
    }
    public function isValid_0() {
        if (((($this->units !== null) && (\JN::longValue_0($this->units) > 0)) && (\JN::longValue_0($this->units) < \java\lang\Long::$MAX_VALUE))) {
            return true;
        } else {
            return false;
        }
    }
    public function add_1_Money($moreMoney) {
        $this->add_1($moreMoney->toString_0());
    }
    public function add_1_String($usDollarStr) {
        $this->units = \JR::box('Long', \JR::ladd(\JN::longValue_0($this->units), $this->convertUsdToUnits_1($usDollarStr)));
    }
    public function subtract_1($usDollarStr) {
        $this->units = \JR::box('Long', \JR::lsub(\JN::longValue_0($this->units), $this->convertUsdToUnits_1($usDollarStr)));
    }
    public function multiply_1_Float($multiplier) {
        $this->units = \JR::box('Long', \JN::longValue_0(\JR::box('Float', \JR::f32(\JR::f32(\JN::longValue_0($this->units)) * \JN::floatValue_0($multiplier)))));
    }
    public function multiply_1_int($multiplier) {
        $this->units = \JR::box('Long', \JR::lmul(\JN::longValue_0($this->units), $multiplier));
    }
    public function convertUnitsTo_1($currency) {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        if ((\JS::compareTo_1($currency, $this->DEFAULT_CURRENCY) == 0)) {
            $dollar = \JR::ldiv(\JN::longValue_0($this->units), 100);
            $cents = \JR::lsub(\JN::longValue_0($this->units), (\JR::lmul($dollar, 100)));
            $stringBuffer->append_1(\JN::toString_0(\JR::box('Long', $dollar)));
            $stringBuffer->append_1(\org\allbinary\logic\io\path\AbPathData::getInstance_0()->EXTENSION_SEP);
            if (($cents < 10)) {
                $stringBuffer->append_1(\org\allbinary\string\CommonPhoneStrings::getInstance_0()->ZERO);
            }
            $stringBuffer->append_1(\JN::toString_0(\JR::box('Long', $cents)));
        }
        return $stringBuffer->toString_0();
    }
    public function convertUsdToUnits_1($usDollarStr) {
        $localUnit = 0;
        $index = \JS::indexOf_1($usDollarStr, \org\allbinary\logic\io\path\AbPathData::getInstance_0()->EXTENSION_SEP);
        $stringUtil = \org\allbinary\logic\string\StringUtil::getInstance_0();
        $dollarStr = $stringUtil->EMPTY_STRING;
        $centsStr = $stringUtil->EMPTY_STRING;
        if (($index < 1)) {
            $dollarStr = \JR::newString($usDollarStr);
            $centsStr = '00';
        } else {
            $dollarStr = \JR::newString(\JS::substring_2($usDollarStr, 0, $index));
            $centsStr = \JR::newString(\JS::substring_1($usDollarStr, \JR::i32($index + 1)));
        }
        $localUnit = \JN::longValue_0(\JR::box('Long', \JR::lmul(\JN::longValue_0(\JR::box('Long', $dollarStr)), 100)));
        $localUnit = \JR::ladd($localUnit, \JN::longValue_0(\JR::box('Long', $centsStr)));
        return $localUnit;
    }
    public function getUnits_0() {
        return \JN::longValue_0($this->units);
    }
    public function getUnitsLong_0() {
        return $this->units;
    }
    public function toString_0() {
        return \JR::newString($this->convertUnitsTo_1($this->DEFAULT_CURRENCY));
    }
    public function add_1($a1) {
        if (\JR::isStr($a1)) {
            return $this->add_1_String($a1);
        }
        if (\JR::isA($a1, 'Money')) {
            return $this->add_1_Money($a1);
        }
        return $this->add_1_String($a1);
    }
    public function multiply_1($a1) {
        if (\JR::isInt($a1)) {
            return $this->multiply_1_int($a1);
        }
        if (\JR::isNum($a1)) {
            return $this->multiply_1_Float($a1);
        }
        return $this->multiply_1_int($a1);
    }
    public function jinit_Money_1($a1) {
        if (\JR::isInt($a1)) {
            return $this->jinit_Money_1_long($a1);
        }
        if (\JR::isStr($a1)) {
            return $this->jinit_Money_1_String($a1);
        }
        if (\JR::isA($a1, 'Money')) {
            return $this->jinit_Money_1_Money($a1);
        }
        return $this->jinit_Money_1_long($a1);
    }
}

\org\allbinary\business\user\commerce\money\Money::jclinit();

