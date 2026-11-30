<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\java\byteutil;

class ByteUtil extends \java\lang\Object_ {
    public static $jci_ByteUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ByteUtil) {
            return;
        }
        self::$jci_ByteUtil = true;
        self::$instance = (new \org\allbinary\logic\java\byteutil\ByteUtil())->jinit_ByteUtil_0();
    }

    public function initFields_ByteUtil() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_ByteUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_ByteUtil();
        return $this;
    }
    public function xor_2($array, $mask) {
        $bytes = \JR::newArray(\count($array), 0);
        $size = \count($array);
        $index = 0;
        $currentByte = 0;
        while (($index < $size)) {
            $currentByte = $array[$index];
            $bytes[$index] = \JR::i8((($currentByte ^ $mask)));
            $index = \JR::i32($index + 1);
        }
        return $bytes;
    }
    public function not_1($array) {
        $bytes = \JR::newArray(\count($array), 0);
        $size = \count($array);
        $index = 0;
        while (($index < $size)) {
            $bytes[$index] = \JR::i8((~$array[$index]));
            $index = \JR::i32($index + 1);
        }
        return $bytes;
    }
    public function xorByte_2($array, $index) {
        $mask = 0;
        if (($index == 0)) {
            $mask = 1;
        }
        if (($index == 1)) {
            $mask = 2;
        }
        if (($index == 2)) {
            $mask = 4;
        }
        if (($index == 3)) {
            $mask = 8;
        }
        if (($index == 4)) {
            $mask = 16;
        }
        if (($index == 5)) {
            $mask = 32;
        }
        if (($index == 6)) {
            $mask = 64;
        }
        if (($index == 7)) {
            $mask = \JR::i8(-127);
        }
        return $this->xor_2($array, $mask);
    }
    public function compare_2($newByteArray, $oldByteArray) {
        if ((\count($newByteArray) != \count($oldByteArray))) {
            return false;
        } else {
        }
        $size = \count($newByteArray);
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            if (($newByteArray[$index] != $oldByteArray[$index])) {
                return false;
            }
        }
        return true;
    }
    public function compareWithStats_4($newByteArray, $newSize, $oldByteArray, $stats) {
        if (($newSize != \count($oldByteArray))) {
            $stats[0] = -1;
            $stats[2] = $newSize;
            $stats[3] = \count($oldByteArray);
            return false;
        } else {
            $stats[0] = $newSize;
        }
        $stats[1] = 0;
        $size = $newSize;
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            if (($newByteArray[$index] != $oldByteArray[$index])) {
                return false;
            }
            $stats[1] = \JR::i32($stats[1] + 1);
        }
        return true;
    }
}

\org\allbinary\logic\java\byteutil\ByteUtil::jclinit();

