<?php
// Generated Code Do Not Modify
namespace org\allbinary\util;

class BasicArrayList extends \java\lang\Object_ {
    public $arrayUtil = null;
    public $objectArray = null;
    public $currentIndex = 0;
    public static $jci_BasicArrayList = false;
    public static $SIZE = ', Size: ';

    public static function jclinit() {
        if (self::$jci_BasicArrayList) {
            return;
        }
        self::$jci_BasicArrayList = true;
    }

    public function initFields_BasicArrayList() {
        $this->arrayUtil = \org\allbinary\util\ArrayUtil::getInstance_0();
        $this->currentIndex = 0;
        return $this;
    }
    public function jinit_BasicArrayList_1($objectArray) {
        $this->jinit_Object_0();
        $this->initFields_BasicArrayList();
        $this->objectArray = $objectArray;
        return $this;
    }
    public function addAt_2($index, $element) {
        if ((($index > $this->currentIndex) || ($index < 0))) {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $stringBuffer->append_1(\org\allbinary\string\CommonLabels::getInstance_0()->INDEX_LABEL);
            $stringBuffer->appendint_1($index);
            $stringBuffer->append_1(self::$SIZE);
            $stringBuffer->appendint_1($this->currentIndex);
            throw \JR::t((new \java\lang\IndexOutOfBoundsException())->jinit_IndexOutOfBoundsException_1($stringBuffer->toString_0()));
        }
        $this->ensureCapacity_1(\JR::i32($this->currentIndex + 1));
        \java\lang\System::arraycopy_5($this->objectArray, $index, $this->objectArray, \JR::i32($index + 1), \JR::i32($this->currentIndex - $index));
        $this->objectArray[$index] = $element;
        $this->currentIndex = \JR::i32($this->currentIndex + 1);
    }
    public function add_1($anyType) {
        $this->ensureCapacity_1(\JR::i32($this->currentIndex + 1));
        $this->objectArray[\JR::postInc($this->currentIndex, +1, 'INT')] = $anyType;
        return true;
    }
    public function removeAt_1($index) {
        if (($index >= $this->currentIndex)) {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $stringBuffer->append_1(\org\allbinary\string\CommonLabels::getInstance_0()->INDEX_LABEL);
            $stringBuffer->appendint_1($index);
            $stringBuffer->append_1(self::$SIZE);
            $stringBuffer->appendint_1($this->currentIndex);
            throw \JR::t((new \java\lang\IndexOutOfBoundsException())->jinit_IndexOutOfBoundsException_1($stringBuffer->toString_0()));
        }
        $oldValue = $this->objectArray[$index];
        $numMoved = \JR::i32(\JR::i32($this->currentIndex - $index) - 1);
        if (($numMoved > 0)) {
            \java\lang\System::arraycopy_5($this->objectArray, \JR::i32($index + 1), $this->objectArray, $index, $numMoved);
        }
        $this->objectArray[\JR::preInc($this->currentIndex, -1, 'INT')] = null;
        return $oldValue;
    }
    public function remove_1($anyType) {
        if (($anyType === null)) {
            $index = 0;
            for (; ($index < $this->currentIndex); $index = \JR::i32($index + 1)) {
                if (($this->objectArray[$index] === null)) {
                    $numMoved = \JR::i32(\JR::i32($this->currentIndex - $index) - 1);
                    if (($numMoved > 0)) {
                        \java\lang\System::arraycopy_5($this->objectArray, \JR::i32($index + 1), $this->objectArray, $index, $numMoved);
                    }
                    $this->objectArray[\JR::preInc($this->currentIndex, -1, 'INT')] = null;
                    return true;
                }
            }
        } else {
            $index = 0;
            for (; ($index < $this->currentIndex); $index = \JR::i32($index + 1)) {
                if ((($anyType === $this->objectArray[$index]) || \JV::equals_1($anyType, $this->objectArray[$index]))) {
                    $numMoved = \JR::i32(\JR::i32($this->currentIndex - $index) - 1);
                    if (($numMoved > 0)) {
                        \java\lang\System::arraycopy_5($this->objectArray, \JR::i32($index + 1), $this->objectArray, $index, $numMoved);
                    }
                    $this->objectArray[\JR::preInc($this->currentIndex, -1, 'INT')] = null;
                    return true;
                }
            }
        }
        return false;
    }
    public function removeAll2_1($list) {
        $result = true;
        $size = $list->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            if ($this->remove_1($list->get_1($index))) {
            } else {
                $result = false;
            }
        }
        return $result;
    }
    public function addAll2_1($list) {
        $this->ensureCapacity_1(\JR::arith('PLUS', $this->currentIndex, $list->currentIndex));
        $listSize = $list->currentIndex;
        $index = 0;
        for (; ($index < $listSize); $index = \JR::i32($index + 1)) {
            $this->objectArray[\JR::postInc($this->currentIndex, +1, 'INT')] = $list->objectArray[$index];
        }
        return true;
    }
    public function addAllList_1($list) {
        $newObjectArray = $list->toArray_0();
        return $this->addAll_1($newObjectArray);
    }
    public function addAll_1($newObjectArray) {
        $numSize = \count($newObjectArray);
        $this->ensureCapacity_1(\JR::i32($this->currentIndex + $numSize));
        \java\lang\System::arraycopy_5($newObjectArray, 0, $this->objectArray, $this->currentIndex, $numSize);
        $this->currentIndex = \JR::i32($this->currentIndex + $numSize);
        return ($numSize != 0);
    }
    public function ensureCapacity_1($minSize) {
        $oldCapacity = \count($this->objectArray);
        if (($minSize > $oldCapacity)) {
            $newCapacity = \JR::i32((\JR::shr((\JR::i32($oldCapacity * 3)), 1)) + 1);
            if (($newCapacity < $minSize)) {
                $newCapacity = $minSize;
            }
            $this->objectArray = $this->arrayUtil->copyOf_2($this->objectArray, $newCapacity);
        }
    }
    public function trimToSize_0() {
        $oldCapacity = \count($this->objectArray);
        if (($this->currentIndex < $oldCapacity)) {
            $this->objectArray = $this->arrayUtil->copyOf_2($this->objectArray, $this->currentIndex);
        }
    }
    public function indexOf_1($anyType) {
        if (($anyType === null)) {
            $i = 0;
            for (; ($i < $this->currentIndex); $i = \JR::i32($i + 1)) {
                if (($this->objectArray[$i] === null)) {
                    return $i;
                }
            }
        } else {
            $i = 0;
            for (; ($i < $this->currentIndex); $i = \JR::i32($i + 1)) {
                if (\JV::equals_1($anyType, $this->objectArray[$i])) {
                    return $i;
                }
            }
        }
        return -1;
    }
    public function lastIndexOf_1($anyType) {
        if (($anyType === null)) {
            $i = \JR::i32($this->currentIndex - 1);
            for (; ($i >= 0); $i = \JR::i32($i - 1)) {
                if (($this->objectArray[$i] === null)) {
                    return $i;
                }
            }
        } else {
            $i = \JR::i32($this->currentIndex - 1);
            for (; ($i >= 0); $i = \JR::i32($i - 1)) {
                if (\JV::equals_1($anyType, $this->objectArray[$i])) {
                    return $i;
                }
            }
        }
        return -1;
    }
    public function get_1($index) {
        if (($index >= $this->currentIndex)) {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $stringBuffer->append_1(\org\allbinary\string\CommonLabels::getInstance_0()->INDEX_LABEL);
            $stringBuffer->appendint_1($index);
            $stringBuffer->append_1(self::$SIZE);
            $stringBuffer->appendint_1($this->currentIndex);
            throw \JR::t((new \java\lang\IndexOutOfBoundsException())->jinit_IndexOutOfBoundsException_1($stringBuffer->toString_0()));
        }
        return $this->objectArray[$index];
    }
    public function set_2($index, $element) {
        if (($index >= $this->currentIndex)) {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $stringBuffer->append_1(\org\allbinary\string\CommonLabels::getInstance_0()->INDEX_LABEL);
            $stringBuffer->appendint_1($index);
            $stringBuffer->append_1(self::$SIZE);
            $stringBuffer->appendint_1($this->currentIndex);
            throw \JR::t((new \java\lang\IndexOutOfBoundsException())->jinit_IndexOutOfBoundsException_1($stringBuffer->toString_0()));
        }
        $oldValue = $this->objectArray[$index];
        $this->objectArray[$index] = $element;
        return $oldValue;
    }
    public function clear_0() {
        $i = 0;
        for (; ($i < $this->currentIndex); $i = \JR::i32($i + 1)) {
            $this->objectArray[$i] = null;
        }
        $this->currentIndex = 0;
    }
    public function size_0() {
        return $this->currentIndex;
    }
    public function isEmpty_0() {
        return ($this->currentIndex == 0);
    }
    public function contains_1($anyType) {
        return ($this->indexOf_1($anyType) >= 0);
    }
    public function toArray_0() {
        return $this->arrayUtil->copyOf_2($this->objectArray, $this->currentIndex);
    }
    public function toArrayType_1($objectArray) {
        if ((\count($objectArray) < $this->currentIndex)) {
            return $this->arrayUtil->copyOfType_3($this->objectArray, $this->currentIndex, \JR::getClass($objectArray));
        }
        \java\lang\System::arraycopy_5($this->objectArray, 0, $objectArray, 0, $this->currentIndex);
        if ((\count($objectArray) > $this->currentIndex)) {
            $objectArray[$this->currentIndex] = null;
        }
        return $objectArray;
    }
    public function clone_0() {
        $size = $this->size_0();
        $list = (new \org\allbinary\util\BasicArrayListS())->jinit_BasicArrayListS_1($size);
        $anyType = null;
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $anyType = $this->objectArray[$index];
            $list->add_1($anyType);
        }
        return $list;
    }
    public function toString_0() {
        $COMMA_SEP = \org\allbinary\string\CommonSeps::getInstance_0()->COMMA_SEP;
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $index = 0;
        for (; ($index < $this->currentIndex); $index = \JR::i32($index + 1)) {
            $stringBuffer->append_1(\JV::toString_0($this->objectArray[$index]));
            $stringBuffer->append_1($COMMA_SEP);
        }
        return $stringBuffer->toString_0();
    }
}

\org\allbinary\util\BasicArrayList::jclinit();

