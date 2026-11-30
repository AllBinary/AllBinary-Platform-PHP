<?php
// Generated Code Do Not Modify
namespace org\allbinary\platform\graphics;

class PlatformBitmapBaseFactory extends \java\lang\Object_ {
    public static $jci_PlatformBitmapBaseFactory = false;
    public static $NULL_PLATFORM_BITMAP_BASE_FACTORY = null;

    public static function jclinit() {
        if (self::$jci_PlatformBitmapBaseFactory) {
            return;
        }
        self::$jci_PlatformBitmapBaseFactory = true;
        self::$NULL_PLATFORM_BITMAP_BASE_FACTORY = (new \org\allbinary\platform\graphics\PlatformBitmapBaseFactory())->jinit_PlatformBitmapBaseFactory_0();
    }

    public function initFields_PlatformBitmapBaseFactory() {
        return $this;
    }

    public function jinit_PlatformBitmapBaseFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_PlatformBitmapBaseFactory();
        return $this;
    }
    public function createBitmap_1($image) {
        return \org\allbinary\platform\graphics\PlatformBitmapBase::$NULL_PLATFORM_BITMAP_BASE;
    }
}

\org\allbinary\platform\graphics\PlatformBitmapBaseFactory::jclinit();

