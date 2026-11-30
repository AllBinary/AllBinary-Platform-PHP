<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\util\cache;

class BasicArrayListResetablePool extends \org\allbinary\logic\util\cache\AbstractArrayListPool {
    public static $jci_BasicArrayListResetablePool = false;

    public static function jclinit() {
        if (self::$jci_BasicArrayListResetablePool) {
            return;
        }
        self::$jci_BasicArrayListResetablePool = true;
    }

    public function initFields_BasicArrayListResetablePool() {
        return $this;
    }
    public function jinit_BasicArrayListResetablePool_1($cacheableInterfaceFactoryInterface) {
        $this->jinit_AbstractArrayListPool_1($cacheableInterfaceFactoryInterface);
        $this->initFields_BasicArrayListResetablePool();
        return $this;
    }
    public function clear_0() {
    }
    public function remove_1($key) {
        $size = $this->buffers->size_0();
        if (($size > 0)) {
            return $this->buffers->removeAt_1(\JR::i32($size - 1));
        } else {
            return $this->cacheableInterfaceFactoryInterface->getInstance_1($key);
        }
    }
}

\org\allbinary\logic\util\cache\BasicArrayListResetablePool::jclinit();

