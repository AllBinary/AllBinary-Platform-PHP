<?php
// Generated Code Do Not Modify
namespace org\allbinary\util;

class CircularIndexUtil extends \java\lang\Object_ {
    public $index = 0;
    public $lastIndex = 0;
    public $size = 0;
    public static $jci_CircularIndexUtil = false;
    public static $NULL_CIRCULAR_INDEX_UTIL = null;

    public static function jclinit() {
        if (self::$jci_CircularIndexUtil) {
            return;
        }
        self::$jci_CircularIndexUtil = true;
        self::$NULL_CIRCULAR_INDEX_UTIL = (new \org\allbinary\util\CircularIndexUtil())->jinit_CircularIndexUtil_2(0, 0);
    }

    public function initFields_CircularIndexUtil() {
        $this->index = 0;
        $this->lastIndex = 0;
        $this->size = 0;
        return $this;
    }
    public function jinit_CircularIndexUtil_2($index, $size) {
        $this->jinit_Object_0();
        $this->initFields_CircularIndexUtil();
        $this->setSize_1($size);
        $this->setIndex_1($index);
        return $this;
    }
    public function next_0() {
        if (($this->index >= $this->lastIndex)) {
            $this->index = 0;
        } else {
            $this->index = \JR::i32($this->index + 1);
        }
        return $this->index;
    }
    public function previous_0() {
        if (($this->index < 1)) {
            $this->index = $this->lastIndex;
        } else {
            $this->index = \JR::i32($this->index - 1);
        }
        return $this->index;
    }
    public function setIndex_1($index) {
        if (($index > $this->lastIndex)) {
            return;
        }
        $this->index = $index;
    }
    public function getIndex_0() {
        return $this->index;
    }
    public static function createInstance_1($max) {
        return (new \org\allbinary\util\CircularIndexUtil())->jinit_CircularIndexUtil_2(0, $max);
    }
    public static function createInstanceAt_2($index, $max) {
        return (new \org\allbinary\util\CircularIndexUtil())->jinit_CircularIndexUtil_2($index, $max);
    }
    public function setSize_1($size) {
        $this->size = $size;
        $this->lastIndex = \JR::i32($size - 1);
        $this->index = 0;
    }
    public function getSize_0() {
        return $this->size;
    }
    public function toString_0() {
        return (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1(\org\allbinary\string\CommonLabels::getInstance_0()->INDEX_LABEL)->appendint_1($this->index)->append_1('lastIndex: ')->appendint_1($this->lastIndex)->append_1('size: ')->appendint_1($this->size)->toString_0();
    }
}

\org\allbinary\util\CircularIndexUtil::jclinit();

