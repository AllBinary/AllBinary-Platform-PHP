<?php
// Generated Code Do Not Modify
namespace org\allbinary\image;

class GameFeatureImageCacheFactory extends \java\lang\Object_ {
    public static $jci_GameFeatureImageCacheFactory = false;

    public static function jclinit() {
        if (self::$jci_GameFeatureImageCacheFactory) {
            return;
        }
        self::$jci_GameFeatureImageCacheFactory = true;
    }

    public function initFields_GameFeatureImageCacheFactory() {
        return $this;
    }

    public function jinit_GameFeatureImageCacheFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_GameFeatureImageCacheFactory();
        return $this;
    }
    public static function getInstance_0() {
        return \org\allbinary\image\ImageCacheFactory::getInstance_0();
    }
    public static function init_0() {
        \org\allbinary\image\ImageCacheFactory::init_0();
    }
    public static function releaseAll_0() {
        \org\allbinary\image\ImageCacheFactory::getInstance_0()->releaseAll_0();
    }
}

\org\allbinary\image\GameFeatureImageCacheFactory::jclinit();

