<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\string;

class StringMaker extends \java\lang\Object_ {
    public $charArray = null;
    public $currentLength = 0;
    public static $jci_StringMaker = false;

    public static function jclinit() {
        if (self::$jci_StringMaker) {
            return;
        }
        self::$jci_StringMaker = true;
    }

    public function initFields_StringMaker() {
        return $this;
    }
    public function jinit_StringMaker_0() {
        $this->jinit_Object_0();
        $this->initFields_StringMaker();
        $this->charArray = \JR::newArray(20, 0);
        return $this;
    }
    public function append_1($string) {
        $stringLength = \JS::length_0($string);
        $this->ensureCapacity_1(\JR::i32($this->currentLength + $stringLength));
        \JS::getChars_4($string, 0, $stringLength, $this->charArray, $this->currentLength);
        $this->currentLength = \JR::i32($this->currentLength + $stringLength);
        return $this;
    }
    public function appendchar_1($c) {
        $this->ensureCapacity_1(\JR::i32($this->currentLength + 1));
        $this->charArray[\JR::postInc($this->currentLength, +1, 'INT')] = $c;
        return $this;
    }
    public function appendCharArray_3($charArray, $start, $end) {
        $this->ensureCapacity_1(\JR::i32($this->currentLength + (\JR::i32($end - $start))));
        $index = $start;
        for (; ($index < $end); $index = \JR::i32($index + 1)) {
            $this->charArray[\JR::postInc($this->currentLength, +1, 'INT')] = $charArray[$index];
        }
        return $this;
    }
    public function appendbyte_1($b) {
        $this->append_1(\java\lang\Integer::toString_1($b));
        return $this;
    }
    public function appendshort_1($b) {
        $this->append_1(\java\lang\Integer::toString_1($b));
        return $this;
    }
    public function appendint_1($i) {
        $this->append_1(\java\lang\Integer::toString_1($i));
        return $this;
    }
    public function appendlong_1($l) {
        $this->append_1(\java\lang\Long::toString_1($l));
        return $this;
    }
    public function appendfloat_1($f) {
        $this->append_1(\java\lang\Float_::toString_1($f));
        return $this;
    }
    public function appendboolean_1($bool) {
        if ($bool) {
            $this->ensureCapacity_1(\JR::i32($this->currentLength + 4));
            $this->charArray[\JR::postInc($this->currentLength, +1, 'INT')] = 116;
            $this->charArray[\JR::postInc($this->currentLength, +1, 'INT')] = 114;
            $this->charArray[\JR::postInc($this->currentLength, +1, 'INT')] = 117;
            $this->charArray[\JR::postInc($this->currentLength, +1, 'INT')] = 101;
        } else {
            $this->ensureCapacity_1(\JR::i32($this->currentLength + 5));
            $this->charArray[\JR::postInc($this->currentLength, +1, 'INT')] = 102;
            $this->charArray[\JR::postInc($this->currentLength, +1, 'INT')] = 97;
            $this->charArray[\JR::postInc($this->currentLength, +1, 'INT')] = 108;
            $this->charArray[\JR::postInc($this->currentLength, +1, 'INT')] = 115;
            $this->charArray[\JR::postInc($this->currentLength, +1, 'INT')] = 101;
        }
        return $this;
    }
    public function ensureCapacity_1($minSize) {
        $oldCapacity = \count($this->charArray);
        if (($minSize > $oldCapacity)) {
            $newCapacity = \JR::i32($oldCapacity * 3);
            if (($newCapacity < $minSize)) {
                $newCapacity = $minSize;
            }
            $copy = \JR::newArray($newCapacity, 0);
            $min = $this->min_2(\count($this->charArray), $newCapacity);
            \java\lang\System::arraycopy_5($this->charArray, 0, $copy, 0, $min);
            $this->charArray = $copy;
        }
    }
    public function min_2($value, $value2) {
        return ((($value <= $value2)) ? $value : $value2);
    }
    public function delete_2($start, $end) {
        $this->currentLength = \JR::i32($this->currentLength - (\JR::i32($end - $start)));
        return $this;
    }
    public function length_0() {
        return $this->currentLength;
    }
    public function toString_0() {
        return \JR::newString($this->charArray, 0, $this->currentLength);
    }
}

\org\allbinary\logic\string\StringMaker::jclinit();

