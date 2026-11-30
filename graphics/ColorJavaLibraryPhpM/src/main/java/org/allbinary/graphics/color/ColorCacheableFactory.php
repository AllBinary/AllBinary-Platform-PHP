<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\color;

class ColorCacheableFactory extends \java\lang\Object_ implements \org\allbinary\logic\util\cache\CacheableInterfaceFactoryInterface {
    public static $jci_ColorCacheableFactory = false;

    public static function jclinit() {
        if (self::$jci_ColorCacheableFactory) {
            return;
        }
        self::$jci_ColorCacheableFactory = true;
    }

    public function initFields_ColorCacheableFactory() {
        return $this;
    }
    public function jinit_ColorCacheableFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_ColorCacheableFactory();
        return $this;
    }
    public function getInstance_1($key) {
        return (new \org\allbinary\graphics\color\ColorCacheable())->jinit_ColorCacheable_1($key);
    }
}

\org\allbinary\graphics\color\ColorCacheableFactory::jclinit();

