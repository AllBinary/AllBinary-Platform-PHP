<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\util\cache;

class IndexedBasicArrayListCache extends \org\allbinary\logic\util\cache\BaseBasicArrayListCache implements \org\allbinary\logic\util\cache\CacheInterface {
    public $commonStrings = null;
    public $size = 0;
    public $index = 0;
    public static $jci_IndexedBasicArrayListCache = false;

    public static function jclinit() {
        if (self::$jci_IndexedBasicArrayListCache) {
            return;
        }
        self::$jci_IndexedBasicArrayListCache = true;
    }

    public function initFields_IndexedBasicArrayListCache() {
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->size = 0;
        $this->index = 0;
        return $this;
    }
    public static function createCache_1($size) {
        $indexedBasicArrayListCache = (new \org\allbinary\logic\util\cache\IndexedBasicArrayListCache())->jinit_IndexedBasicArrayListCache_0();
        $indexedBasicArrayListCache->init_1($size);
        return $indexedBasicArrayListCache;
    }
    public function jinit_IndexedBasicArrayListCache_0() {
        $this->jinit_BaseBasicArrayListCache_0();
        $this->initFields_IndexedBasicArrayListCache();
        return $this;
    }
    public function init_1($size) {
        if (($this->size < $size)) {
            $this->list->ensureCapacity_1($size);
            $index = \JR::i32($size - 1);
            for (; ($index >= $this->size); $index = \JR::i32($index - 1)) {
                $this->addDefault_0();
            }
            $this->size = $size;
        }
    }
    public function getAt_1($index) {
        return $this->list->objectArray[$index];
    }
    public function addDefault_0() {
    }
    public function addObject_1($anyType) {
        $this->list->add_1($anyType);
    }
    public function add_1($cacheableInterface) {
        $this->list->add_1($cacheableInterface);
    }
    public function addArray_1($cacheableInterfaces) {
        throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('No Imple'));
    }
    public function clear_0() {
        $this->index = 0;
    }
}

\org\allbinary\logic\util\cache\IndexedBasicArrayListCache::jclinit();

