<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\util\cache;

class BaseCircularPool extends \java\lang\Object_ {
    public $circularIndexUtil = null;
    public $OBJECT_ARRAY = null;
    public static $jci_BaseCircularPool = false;

    public static function jclinit() {
        if (self::$jci_BaseCircularPool) {
            return;
        }
        self::$jci_BaseCircularPool = true;
    }

    public function initFields_BaseCircularPool() {
        $this->circularIndexUtil = \org\allbinary\util\CircularIndexUtil::$NULL_CIRCULAR_INDEX_UTIL;
        $this->OBJECT_ARRAY = \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT_ARRAY;
        return $this;
    }

    public function jinit_BaseCircularPool_0() {
        $this->jinit_Object_0();
        $this->initFields_BaseCircularPool();
        return $this;
    }
    public function getNextInstance_0() {
        $anyType = $this->OBJECT_ARRAY[$this->circularIndexUtil->getIndex_0()];
        $this->circularIndexUtil->next_0();
        return $anyType;
    }
    public function init_1($allBinaryObjectFactoryInterface) {
        $this->circularIndexUtil->setIndex_1(0);
        $size = $this->circularIndexUtil->getSize_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $this->OBJECT_ARRAY[$index] = $allBinaryObjectFactoryInterface->getInstance_0();
        }
    }
    public function getInstance_1($index) {
        return $this->OBJECT_ARRAY[$index];
    }
}

\org\allbinary\logic\util\cache\BaseCircularPool::jclinit();

