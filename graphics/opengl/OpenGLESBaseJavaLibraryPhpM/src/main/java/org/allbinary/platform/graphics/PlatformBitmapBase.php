<?php
// Generated Code Do Not Modify
namespace org\allbinary\platform\graphics;

class PlatformBitmapBase extends \java\lang\Object_ {
    public $alpha = 0;
    public $basicColor = null;
    public static $jci_PlatformBitmapBase = false;
    public static $NULL_PLATFORM_BITMAP_BASE = null;

    public static function jclinit() {
        if (self::$jci_PlatformBitmapBase) {
            return;
        }
        self::$jci_PlatformBitmapBase = true;
        self::$NULL_PLATFORM_BITMAP_BASE = (new \org\allbinary\platform\graphics\PlatformBitmapBase())->jinit_PlatformBitmapBase_0();
    }

    public function initFields_PlatformBitmapBase() {
        $this->alpha = 255;
        $this->basicColor = \org\allbinary\graphics\color\BasicColorFactory::getInstance_0()->NULL_COLOR;
        return $this;
    }

    public function jinit_PlatformBitmapBase_0() {
        $this->jinit_Object_0();
        $this->initFields_PlatformBitmapBase();
        return $this;
    }
    public function getWidth_0() {
        return 0;
    }
    public function getHeight_0() {
        return 0;
    }
    public function getImage_0() {
        return \javax\microedition\lcdui\NullImage::$NULL_IMAGE;
    }
}

\org\allbinary\platform\graphics\PlatformBitmapBase::jclinit();

