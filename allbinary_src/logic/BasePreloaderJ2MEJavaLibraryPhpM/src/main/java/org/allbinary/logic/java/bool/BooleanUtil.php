<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\java\bool;

class BooleanUtil extends \java\lang\Object_ {
    public $tsUtil = null;
    public static $jci_BooleanUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_BooleanUtil) {
            return;
        }
        self::$jci_BooleanUtil = true;
        self::$instance = (new \org\allbinary\logic\java\bool\BooleanUtil())->jinit_BooleanUtil_0();
    }

    public function initFields_BooleanUtil() {
        $this->tsUtil = \org\allbinary\TsUtil::getInstance_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_BooleanUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_BooleanUtil();
        return $this;
    }
    public function getFromString_1($booleanString) {
        $stringValidationUtil = \org\allbinary\logic\string\StringValidationUtil::getInstance_0();
        $booleanFactory = \org\allbinary\logic\java\bool\BooleanFactory::getInstance_0();
        if ($stringValidationUtil->isEmpty_1($booleanString)) {
            return false;
        }
        $booleanStringLowerCase = \JS::toLowerCase_0($booleanString);
        if (($this->tsUtil->compareTo_2($booleanStringLowerCase, $booleanFactory->TRUE_STRING) == 0)) {
            return true;
        } else if (($this->tsUtil->compareTo_2($booleanStringLowerCase, $booleanFactory->FALSE_STRING) == 0)) {
            return false;
        } else {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Invalid booleanString - Must be true or false'));
        }
    }
    public function isStringBoolean_1($booleanString) {
        $booleanFactory = \org\allbinary\logic\java\bool\BooleanFactory::getInstance_0();
        $booleanStringLowerCase = \JS::toLowerCase_0($booleanString);
        if (((\JS::compareTo_1($booleanStringLowerCase, $booleanFactory->TRUE_STRING) == 0) || (\JS::compareTo_1($booleanStringLowerCase, $booleanFactory->FALSE_STRING) == 0))) {
            return true;
        }
        return false;
    }
    public function toStringFromBooleanArray_1($booleanArray) {
        $stringMaker = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $size = \count($booleanArray);
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $stringMaker->appendboolean_1($booleanArray[$index]);
        }
        return $stringMaker->toString_0();
    }
}

\org\allbinary\logic\java\bool\BooleanUtil::jclinit();

