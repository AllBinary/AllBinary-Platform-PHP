<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\image;

class ImageArrayRotationAnimationCacheableInterfaceFactory extends \java\lang\Object_ implements \org\allbinary\logic\util\cache\CacheableInterfaceFactoryInterface {
    public static $jci_ImageArrayRotationAnimationCacheableInterfaceFactory = false;

    public static function jclinit() {
        if (self::$jci_ImageArrayRotationAnimationCacheableInterfaceFactory) {
            return;
        }
        self::$jci_ImageArrayRotationAnimationCacheableInterfaceFactory = true;
    }

    public function initFields_ImageArrayRotationAnimationCacheableInterfaceFactory() {
        return $this;
    }

    public function jinit_ImageArrayRotationAnimationCacheableInterfaceFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_ImageArrayRotationAnimationCacheableInterfaceFactory();
        return $this;
    }
    public function getInstance_1($key) {
        return (new \org\allbinary\animation\image\ImageArrayRotationAnimationCacheable())->jinit_ImageArrayRotationAnimationCacheable_2($key, \org\allbinary\animation\AnimationBehavior::getInstance_0());
    }
}

\org\allbinary\animation\image\ImageArrayRotationAnimationCacheableInterfaceFactory::jclinit();

