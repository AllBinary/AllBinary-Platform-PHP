<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\util\cache;

class BasicArrayListCacheableInterfaceFactory extends \java\lang\Object_ implements \org\allbinary\logic\util\cache\CacheableInterfaceFactoryInterface {
    public static $jci_BasicArrayListCacheableInterfaceFactory = false;

    public static function jclinit() {
        if (self::$jci_BasicArrayListCacheableInterfaceFactory) {
            return;
        }
        self::$jci_BasicArrayListCacheableInterfaceFactory = true;
    }

    public function initFields_BasicArrayListCacheableInterfaceFactory() {
        return $this;
    }

    public function jinit_BasicArrayListCacheableInterfaceFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_BasicArrayListCacheableInterfaceFactory();
        return $this;
    }
    public function getInstance_1($key) {
        return (new \org\allbinary\logic\util\cache\BasicArrayListCacheable())->jinit_BasicArrayListCacheable_0();
    }
}

\org\allbinary\logic\util\cache\BasicArrayListCacheableInterfaceFactory::jclinit();

