<?php
// Generated Code Do Not Modify
namespace org\allbinary\image;

class ImageCacheFactory extends \java\lang\Object_ {
    public static $jci_ImageCacheFactory = false;
    public static $IMAGE_CACHE = null;

    public static function jclinit() {
        if (self::$jci_ImageCacheFactory) {
            return;
        }
        self::$jci_ImageCacheFactory = true;
        self::$IMAGE_CACHE = (new \org\allbinary\image\ImageCache())->jinit_ImageCache_0();
    }

    public function initFields_ImageCacheFactory() {
        return $this;
    }

    public function jinit_ImageCacheFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_ImageCacheFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$IMAGE_CACHE;
    }
    public static function init_0() {
    }
}

\org\allbinary\image\ImageCacheFactory::jclinit();

