<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\util\cache;

class BasicArrayListPool extends \org\allbinary\logic\util\cache\AbstractArrayListPool {
    public static $jci_BasicArrayListPool = false;

    public static function jclinit() {
        if (self::$jci_BasicArrayListPool) {
            return;
        }
        self::$jci_BasicArrayListPool = true;
    }

    public function initFields_BasicArrayListPool() {
        return $this;
    }
    public function jinit_BasicArrayListPool_1($cacheableInterfaceFactoryInterface) {
        $this->jinit_AbstractArrayListPool_1($cacheableInterfaceFactoryInterface);
        $this->initFields_BasicArrayListPool();
        return $this;
    }
    public function clear_0() {
        $this->buffers->clear_0();
    }
    public function remove_1($key) {
        $size = $this->buffers->size_0();
        if (($size > 0)) {
            return $this->buffers->removeAt_1(\JR::i32($size - 1));
        } else {
            return $this->cacheableInterfaceFactoryInterface->getInstance_1($key);
        }
    }
    public function addAll_1($usedList) {
        $index = $usedList->size_0();
        for (; (\JR::preInc($index, -1, 'INT') >= 0); ) {
            $anyType = $usedList->objectArray[$index];
            $this->add_1($anyType);
        }
        $usedList->clear_0();
    }
    public function releaseUsedBackToPool_1($usedList) {
        $index = $usedList->size_0();
        for (; (\JR::preInc($index, -1, 'INT') >= 0); ) {
            $list = $usedList->objectArray[$index];
            if (($list->size_0() == 0)) {
                $usedList->removeAt_1($index);
                $this->add_1($list);
            }
        }
    }
}

\org\allbinary\logic\util\cache\BasicArrayListPool::jclinit();

