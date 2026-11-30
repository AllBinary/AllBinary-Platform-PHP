<?php
// Generated Code Do Not Modify
namespace org\allbinary\platform\opengles;

class PlatformTextureBaseFactory extends \java\lang\Object_ {
    public $commonStrings = null;
    public static $jci_PlatformTextureBaseFactory = false;
    public static $NULL_PLATFORM_TEXTURE_BASE_FACTORY = null;

    public static function jclinit() {
        if (self::$jci_PlatformTextureBaseFactory) {
            return;
        }
        self::$jci_PlatformTextureBaseFactory = true;
        self::$NULL_PLATFORM_TEXTURE_BASE_FACTORY = (new \org\allbinary\platform\opengles\PlatformTextureBaseFactory())->jinit_PlatformTextureBaseFactory_0();
    }

    public function initFields_PlatformTextureBaseFactory() {
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }

    public function jinit_PlatformTextureBaseFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_PlatformTextureBaseFactory();
        return $this;
    }
    public function load_6($gl, $target, $level, $image, $border, $flip) {
    }
}

\org\allbinary\platform\opengles\PlatformTextureBaseFactory::jclinit();

