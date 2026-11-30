<?php
// Generated Code Do Not Modify
namespace org\allbinary\image\opengles;

class OpenGLImageCacheFactory extends \java\lang\Object_ {
    public static $jci_OpenGLImageCacheFactory = false;
    public static $IMAGE_CACHE = null;

    public static function jclinit() {
        if (self::$jci_OpenGLImageCacheFactory) {
            return;
        }
        self::$jci_OpenGLImageCacheFactory = true;
        self::$IMAGE_CACHE = \org\allbinary\image\ImageCache::$NULL_IMAGE_CACHE;
    }

    public function initFields_OpenGLImageCacheFactory() {
        return $this;
    }

    public function jinit_OpenGLImageCacheFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_OpenGLImageCacheFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$IMAGE_CACHE;
    }
    public static function init_0() {
        if ((self::$IMAGE_CACHE === null)) {
        }
    }
}

\org\allbinary\image\opengles\OpenGLImageCacheFactory::jclinit();

