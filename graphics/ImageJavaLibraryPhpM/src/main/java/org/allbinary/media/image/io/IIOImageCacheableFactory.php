<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\image\io;

class IIOImageCacheableFactory extends \java\lang\Object_ implements \org\allbinary\logic\util\cache\CacheableInterfaceFactoryInterface {
    public static $jci_IIOImageCacheableFactory = false;

    public static function jclinit() {
        if (self::$jci_IIOImageCacheableFactory) {
            return;
        }
        self::$jci_IIOImageCacheableFactory = true;
    }

    public function initFields_IIOImageCacheableFactory() {
        return $this;
    }
    public function jinit_IIOImageCacheableFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_IIOImageCacheableFactory();
        return $this;
    }
    public function getInstance_1($key) {
        return (new \org\allbinary\media\image\io\IIOImageCacheable())->jinit_IIOImageCacheable_1($key);
    }
}

\org\allbinary\media\image\io\IIOImageCacheableFactory::jclinit();

