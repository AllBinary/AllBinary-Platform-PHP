<?php
// Generated Code Do Not Modify
namespace org\allbinary\util;

class ArrayUtil extends \java\lang\Object_ {
    public $mathUtil = null;
    public static $jci_ArrayUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ArrayUtil) {
            return;
        }
        self::$jci_ArrayUtil = true;
        self::$instance = (new \org\allbinary\util\ArrayUtil())->jinit_ArrayUtil_0();
    }

    public function initFields_ArrayUtil() {
        $this->mathUtil = \org\allbinary\logic\math\MathUtil::getInstance_0();
        return $this;
    }

    public function jinit_ArrayUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_ArrayUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function copyOf_2($original, $newLength) {
        return $this->copyOfType_3($original, $newLength, \JR::getClass($original));
    }
    public function copyOfType_3($original, $newLength, $newType) {
        $copy = \JR::newArray($newLength, null);
        \java\lang\System::arraycopy_5($original, 0, $copy, 0, $this->mathUtil->min_2(\count($original), $newLength));
        return $copy;
    }
    public function copyOfbyte_2($original, $newLength) {
        $copy = \JR::newArray($newLength, 0);
        \java\lang\System::arraycopy_5($original, 0, $copy, 0, $this->mathUtil->min_2(\count($original), $newLength));
        return $copy;
    }
    public function copyOfshort_2($original, $newLength) {
        $copy = \JR::newArray($newLength, 0);
        \java\lang\System::arraycopy_5($original, 0, $copy, 0, $this->mathUtil->min_2(\count($original), $newLength));
        return $copy;
    }
    public function copyOfint_2($original, $newLength) {
        $copy = \JR::newArray($newLength, 0);
        \java\lang\System::arraycopy_5($original, 0, $copy, 0, $this->mathUtil->min_2(\count($original), $newLength));
        return $copy;
    }
    public function copyOflong_2($original, $newLength) {
        $copy = \JR::newArray($newLength, 0);
        \java\lang\System::arraycopy_5($original, 0, $copy, 0, $this->mathUtil->min_2(\count($original), $newLength));
        return $copy;
    }
    public function copyOfchar_2($original, $newLength) {
        $copy = \JR::newArray($newLength, 0);
        \java\lang\System::arraycopy_5($original, 0, $copy, 0, $this->mathUtil->min_2(\count($original), $newLength));
        return $copy;
    }
    public function copyOffloat_2($original, $newLength) {
        $copy = \JR::newArray($newLength, 0.0);
        \java\lang\System::arraycopy_5($original, 0, $copy, 0, $this->mathUtil->min_2(\count($original), $newLength));
        return $copy;
    }
    public function copyOfdouble_2($original, $newLength) {
        $copy = \JR::newArray($newLength, 0.0);
        \java\lang\System::arraycopy_5($original, 0, $copy, 0, $this->mathUtil->min_2(\count($original), $newLength));
        return $copy;
    }
    public function copyOfboolean_2($original, $newLength) {
        $copy = \JR::newArray($newLength, false);
        \java\lang\System::arraycopy_5($original, 0, $copy, 0, $this->mathUtil->min_2(\count($original), $newLength));
        return $copy;
    }
    public function reverse_1($intArray) {
        $length = \JR::i32(\count($intArray) - 1);
        $temp = 0;
        $size = \JR::idiv($length, 2);
        $index = 0;
        for (; ($index <= $size); $index = \JR::i32($index + 1)) {
            $temp = $intArray[$index];
            $intArray[$index] = $intArray[\JR::i32($length - $index)];
            $intArray[\JR::i32($length - $index)] = $temp;
        }
    }
    public function flip_3($intArray, $width, $height) {
        $length = \JR::i32($height - 1);
        $temp = 0;
        $index = 0;
        $rowIndex = 0;
        $y = 0;
        for (; ($y <= \JR::idiv($length, 2)); $y = \JR::i32($y + 1)) {
            $x = 0;
            for (; ($x < $width); $x = \JR::i32($x + 1)) {
                $rowIndex = (\JR::i32((\JR::i32($length - $y)) * $width));
                $index = \JR::i32($x + (\JR::i32($y * $width)));
                $temp = $intArray[$index];
                $intArray[$index] = $intArray[\JR::i32($rowIndex + $x)];
                $intArray[\JR::i32($rowIndex + $x)] = $temp;
            }
        }
    }
    public function toStringFromTwoDimensionaArray_1($twoDimensionalIntArray) {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $commonSeps = \org\allbinary\string\CommonSeps::getInstance_0();
        $endIndex = \count($twoDimensionalIntArray);
        $endIndex2 = \count($twoDimensionalIntArray[0]);
        $index = 0;
        for (; ($index < $endIndex); $index = \JR::i32($index + 1)) {
            $stringBuffer->append_1($commonSeps->BRACE_OPEN);
            $index2 = 0;
            for (; ($index2 < $endIndex2); $index2 = \JR::i32($index2 + 1)) {
                $stringBuffer->appendint_1(\JR::d2i($twoDimensionalIntArray[$index][$index2]));
                $stringBuffer->append_1($commonSeps->COMMA_SEP);
            }
            $stringBuffer->append_1($commonSeps->BRACE_CLOSE);
            $stringBuffer->append_1($commonSeps->NEW_LINE);
        }
        return $stringBuffer->toString_0();
    }
    public function toStringFromObjectArray_1($objectArray) {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $commonSeps = \org\allbinary\string\CommonSeps::getInstance_0();
        $index = 0;
        for (; ($index < \count($objectArray)); $index = \JR::i32($index + 1)) {
            $stringBuffer->append_1(\org\allbinary\logic\string\StringUtil::getInstance_0()->toString_1($objectArray[$index]));
            $stringBuffer->append_1($commonSeps->COMMA_SEP);
        }
        return $stringBuffer->toString_0();
    }
    public function toStringFromByteArray_1($byteArray) {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $commonSeps = \org\allbinary\string\CommonSeps::getInstance_0();
        $index = 0;
        for (; ($index < \count($byteArray)); $index = \JR::i32($index + 1)) {
            $stringBuffer->appendbyte_1($byteArray[$index]);
            $stringBuffer->append_1($commonSeps->COMMA_SEP);
        }
        return $stringBuffer->toString_0();
    }
}

\org\allbinary\util\ArrayUtil::jclinit();

