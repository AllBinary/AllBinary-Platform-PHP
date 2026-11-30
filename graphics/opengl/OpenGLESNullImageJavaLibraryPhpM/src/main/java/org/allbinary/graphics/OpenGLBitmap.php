<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics;

class OpenGLBitmap extends \org\allbinary\platform\graphics\PlatformBitmapBase {
    public $bitmap = null;
    public static $jci_OpenGLBitmap = false;

    public static function jclinit() {
        if (self::$jci_OpenGLBitmap) {
            return;
        }
        self::$jci_OpenGLBitmap = true;
    }

    public function initFields_OpenGLBitmap() {
        return $this;
    }
    public function jinit_OpenGLBitmap_1($bitmap) {
        $this->jinit_PlatformBitmapBase_0();
        $this->initFields_OpenGLBitmap();
        $this->bitmap = $bitmap;
        return $this;
    }
    public function getPixels_7($pixels, $offset, $stride, $x, $y, $width, $height) {
    }
    public function setPixels_7($pixels, $offset, $stride, $x, $y, $width, $height) {
    }
    public function recycle_0() {
    }
}

\org\allbinary\graphics\OpenGLBitmap::jclinit();

