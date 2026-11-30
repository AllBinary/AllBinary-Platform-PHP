<?php
// Generated Code Do Not Modify
namespace org\allbinary\platform\graphics;

class PlatformBitmapBase extends \java\lang\Object_ {
    public static $jci_PlatformBitmapBase = false;

    public static function jclinit() {
        if (self::$jci_PlatformBitmapBase) {
            return;
        }
        self::$jci_PlatformBitmapBase = true;
    }

    public function initFields_PlatformBitmapBase() {
        return $this;
    }

    public function jinit_PlatformBitmapBase_0() {
        $this->jinit_Object_0();
        $this->initFields_PlatformBitmapBase();
        return $this;
    }
    public function getImage_0() {
        return \javax\microedition\lcdui\NullImage::$NULL_IMAGE;
    }
}

\org\allbinary\platform\graphics\PlatformBitmapBase::jclinit();

