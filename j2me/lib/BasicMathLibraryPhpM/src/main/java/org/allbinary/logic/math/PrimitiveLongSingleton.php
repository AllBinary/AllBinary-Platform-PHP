<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\math;

class PrimitiveLongSingleton extends \java\lang\Object_ {
    public $UNK = null;
    public $NUMBER_ARRAY = null;
    public $NUMBER_CHAR_ARRAY = null;
    public $NUMBER_CHAR_ARRAYS = null;
    public $ZERO = null;
    public static $jci_PrimitiveLongSingleton = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_PrimitiveLongSingleton) {
            return;
        }
        self::$jci_PrimitiveLongSingleton = true;
        self::$instance = (new \org\allbinary\logic\math\PrimitiveLongSingleton())->jinit_PrimitiveLongSingleton_0();
    }

    public function initFields_PrimitiveLongSingleton() {
        $this->UNK = \JR::arr([85, 110, 107]);
        $this->NUMBER_ARRAY = \JR::arr([0, 1, 2, 3, 4, 5, 6, 7, 8, 9]);
        $this->NUMBER_CHAR_ARRAY = \JR::arr([48, 49, 50, 51, 52, 53, 54, 55, 56, 57]);
        $this->NUMBER_CHAR_ARRAYS = \JR::arr([\JR::arr([48]), \JR::arr([49]), \JR::arr([50]), \JR::arr([51]), \JR::arr([52]), \JR::arr([53]), \JR::arr([54]), \JR::arr([55]), \JR::arr([56]), \JR::arr([57])]);
        $this->ZERO = \JR::arr([$this->NUMBER_CHAR_ARRAY[0]]);
        return $this;
    }

    public function jinit_PrimitiveLongSingleton_0() {
        $this->jinit_Object_0();
        $this->initFields_PrimitiveLongSingleton();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function getNumberFromChar_1($numberAsChar) {
        $size = \count($this->NUMBER_CHAR_ARRAY);
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            if (($this->NUMBER_CHAR_ARRAY[$index] == $numberAsChar)) {
                return $this->NUMBER_ARRAY[$index];
            }
        }
        throw \JR::t((new \java\lang\Exception())->jinit_Exception_1((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('numberAsChar was not in array: ')->appendchar_1($numberAsChar)->toString_0()));
    }
}

\org\allbinary\logic\math\PrimitiveLongSingleton::jclinit();

