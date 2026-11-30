<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\util\cache;

class AbstractArrayListPool extends \java\lang\Object_ implements \org\allbinary\logic\util\cache\PoolInterface {
    public $commonStrings = null;
    public $buffers = null;
    public $cacheableInterfaceFactoryInterface = null;
    public static $jci_AbstractArrayListPool = false;

    public static function jclinit() {
        if (self::$jci_AbstractArrayListPool) {
            return;
        }
        self::$jci_AbstractArrayListPool = true;
    }

    public function initFields_AbstractArrayListPool() {
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->buffers = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $this;
    }
    public function jinit_AbstractArrayListPool_1($cacheableInterfaceFactoryInterface) {
        $this->jinit_Object_0();
        $this->initFields_AbstractArrayListPool();
        $this->cacheableInterfaceFactoryInterface = $cacheableInterfaceFactoryInterface;
        return $this;
    }
    public function clear_0() {
        throw \JR::t((new \java\lang\Exception())->jinit_Exception_1($this->commonStrings->NOT_IMPLEMENTED));
    }
    public function remove_1($key) {
        throw \JR::t((new \java\lang\Exception())->jinit_Exception_1($this->commonStrings->NOT_IMPLEMENTED));
    }
    public function add_1($cacheableInterface) {
        $this->buffers->add_1($cacheableInterface);
    }
    public function addArray_1($cacheableInterfaces) {
        $index = 0;
        for (; ($index < \count($cacheableInterfaces)); $index = \JR::i32($index + 1)) {
            $this->buffers->add_1($cacheableInterfaces[$index]);
        }
    }
}

\org\allbinary\logic\util\cache\AbstractArrayListPool::jclinit();

