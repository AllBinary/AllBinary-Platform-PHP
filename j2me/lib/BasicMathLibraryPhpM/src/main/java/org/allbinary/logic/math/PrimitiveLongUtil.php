<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\math;

class PrimitiveLongUtil extends \java\lang\Object_ {
    public $logUtil = null;
    public $powerOfTen = 0;
    public $maxValue = 0;
    public $maxDigits = 0;
    public $charArray = null;
    public $currentTotalDigits = 0;
    public $primitiveLongSingleton = null;
    public static $jci_PrimitiveLongUtil = false;

    public static function jclinit() {
        if (self::$jci_PrimitiveLongUtil) {
            return;
        }
        self::$jci_PrimitiveLongUtil = true;
    }

    public function initFields_PrimitiveLongUtil() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->primitiveLongSingleton = \org\allbinary\logic\math\PrimitiveLongSingleton::getInstance_0();
        return $this;
    }
    public static function createPowerOfTen_1($powerOfTen) {
        $primitiveLongUtil = (new \org\allbinary\logic\math\PrimitiveLongUtil())->jinit_PrimitiveLongUtil_2($powerOfTen, \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT);
        if ((\JR::irem($powerOfTen, 10) != 0)) {
            $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $logUtil->put_4($commonStrings->EXCEPTION, $primitiveLongUtil, $commonStrings->CONSTRUCTOR, (new \java\lang\Exception())->jinit_Exception_1('Max must be power of 10'));
        }
        return $primitiveLongUtil;
    }
    public function jinit_PrimitiveLongUtil_2($powerOfTen, $unused) {
        $this->jinit_Object_0();
        $this->initFields_PrimitiveLongUtil();
        $this->maxDigits = \org\allbinary\logic\math\MathUtil::getInstance_0()->getTotalDigits_1($powerOfTen);
        $this->powerOfTen = $powerOfTen;
        $this->maxValue = \JR::i32((\JR::i32($powerOfTen * 10)) - 1);
        $this->charArray = \JR::newArray($this->maxDigits, 0);
        return $this;
    }
    public function getCharArray_1($value) {
        if (($value < 10)) {
            $this->setCurrentTotalDigits_1(1);
            return $this->primitiveLongSingleton->NUMBER_CHAR_ARRAYS[$value];
        }
        if (($value > $this->maxValue)) {
            $this->setCurrentTotalDigits_1(3);
            return $this->primitiveLongSingleton->UNK;
        }
        $index = 0;
        $div = $this->powerOfTen;
        $lastValue = 0;
        while (($div >= 1)) {
            $digit = \JR::idiv((\JR::i32($value - $lastValue)), $div);
            if ((($digit >= 0) && ($digit < 10))) {
                if ((($digit == 0) && ($index == 0))) {
                } else {
                    $this->charArray[\JR::postInc($index, +1, 'INT')] = $this->primitiveLongSingleton->NUMBER_CHAR_ARRAY[$digit];
                }
                $lastValue = \JR::i32($lastValue + \JR::i32($digit * $div));
            }
            $div = \JR::idiv($div, 10);
        }
        $this->setCurrentTotalDigits_1($index);
        return $this->charArray;
    }
    public function setCurrentTotalDigits_1($currentTotalDigits) {
        $this->currentTotalDigits = $currentTotalDigits;
    }
    public function getCurrentTotalDigits_0() {
        return $this->currentTotalDigits;
    }
    public function getMaxDigits_0() {
        return $this->maxDigits;
    }
}

\org\allbinary\logic\math\PrimitiveLongUtil::jclinit();

