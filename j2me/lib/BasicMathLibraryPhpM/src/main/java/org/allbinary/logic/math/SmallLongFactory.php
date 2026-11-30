<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\math;

class SmallLongFactory extends \java\lang\Object_ {
    public $NEGATIVE_MAX = 0;
    public $POSITIVE_MAX = 0;
    public $INTEGER_ARRAY = null;
    public $STRING_ARRAY = null;
    public $MIN = 0;
    public $lastMin = 0;
    public $lastNegativeMin = 0;
    public static $jci_SmallLongFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_SmallLongFactory) {
            return;
        }
        self::$jci_SmallLongFactory = true;
        self::$instance = (new \org\allbinary\logic\math\SmallLongFactory())->jinit_SmallLongFactory_0();
    }

    public function initFields_SmallLongFactory() {
        $this->NEGATIVE_MAX = 500;
        $this->POSITIVE_MAX = 0x2D1;
        $this->INTEGER_ARRAY = \JR::newArray(\JR::i32($this->NEGATIVE_MAX + $this->POSITIVE_MAX), null);
        $this->STRING_ARRAY = \JR::newArray(\JR::i32($this->NEGATIVE_MAX + $this->POSITIVE_MAX), null);
        $this->MIN = 0;
        $this->lastMin = 0;
        $this->lastNegativeMin = 0;
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function initWithRange_2($value, $negativeValue) {
        $index = \JR::i32($value - 1);
        for (; ($index >= $this->lastMin); $index = \JR::i32($index - 1)) {
            $this->INTEGER_ARRAY[\JR::i32($index + $this->NEGATIVE_MAX)] = \JR::box('Long', $index);
        }
        $index = \JR::i32($negativeValue - 1);
        for (; ($index >= $this->lastNegativeMin); $index = \JR::i32($index - 1)) {
            $this->INTEGER_ARRAY[$index] = \JR::box('Long', \JR::i32(-$index));
        }
        if (($this->lastMin < $value)) {
            $this->lastMin = $value;
            $this->MIN = $value;
        }
        if (($this->lastNegativeMin < $negativeValue)) {
            $this->lastNegativeMin = $negativeValue;
        }
    }
    public function init_0() {
        if (($this->INTEGER_ARRAY[0] === null)) {
            if ((($this->lastMin < $this->POSITIVE_MAX) || ($this->lastNegativeMin < $this->NEGATIVE_MAX))) {
                $index = \JR::i32($this->POSITIVE_MAX - 1);
                for (; ($index >= $this->lastMin); $index = \JR::i32($index - 1)) {
                    $this->INTEGER_ARRAY[\JR::i32($index + $this->NEGATIVE_MAX)] = \JR::box('Long', $index);
                }
                $index = \JR::i32($this->NEGATIVE_MAX - 1);
                for (; ($index >= $this->lastNegativeMin); $index = \JR::i32($index - 1)) {
                    $this->INTEGER_ARRAY[$index] = \JR::box('Long', \JR::i32(-$index));
                }
                $this->lastMin = $this->POSITIVE_MAX;
                $this->lastNegativeMin = $this->NEGATIVE_MAX;
            }
        }
    }
    public function jinit_SmallLongFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_SmallLongFactory();
        return $this;
    }
    public function getInstanceNoThrow_1($index) {
        if ((\JR::ladd($index, $this->NEGATIVE_MAX) > \JR::i32(\count($this->INTEGER_ARRAY) - 1))) {
            return $this->INTEGER_ARRAY[\JR::i32(-1 + $this->NEGATIVE_MAX)];
        }
        return $this->INTEGER_ARRAY[\JR::i32((\JR::i32($index)) + $this->NEGATIVE_MAX)];
    }
    public function getString_1($index) {
        $i = \JR::i32($index + $this->NEGATIVE_MAX);
        if (($this->STRING_ARRAY[$i] === null)) {
            $this->STRING_ARRAY[$i] = \JV::toString_0($this->INTEGER_ARRAY[$i]);
        }
        return $this->STRING_ARRAY[$i];
    }
}

\org\allbinary\logic\math\SmallLongFactory::jclinit();

