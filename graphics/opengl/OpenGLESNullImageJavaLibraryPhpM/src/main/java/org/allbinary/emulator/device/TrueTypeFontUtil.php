<?php
// Generated Code Do Not Modify
namespace org\allbinary\emulator\device;

class TrueTypeFontUtil extends \org\allbinary\emulator\device\TrueTypeFontUtilBase {
    public $fontImage = null;
    public static $jci_TrueTypeFontUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_TrueTypeFontUtil) {
            return;
        }
        self::$jci_TrueTypeFontUtil = true;
        self::$instance = (new \org\allbinary\emulator\device\TrueTypeFontUtil())->jinit_TrueTypeFontUtil_0();
    }

    public function initFields_TrueTypeFontUtil() {
        $this->fontImage = \org\allbinary\image\opengles\OpenGLESImage::$NULL_OPENGL_IMAGE;
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_TrueTypeFontUtil_0() {
        $this->jinit_TrueTypeFontUtilBase_1(1);
        $this->initFields_TrueTypeFontUtil();
        return $this;
    }
    public function getAsTextureSize_1($textureSize) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function getCellSize_1($cellSize) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function getFontBitmap_4($filename, $fontSize, $cellSize, $basicColor) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function saveFontAtlasAsFile_0() {
    }
    public function getFontBitmapGL_4($gl, $filename, $cellSize, $basicColor) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function getFontWidths_2($filename, $fontSize) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
}

\org\allbinary\emulator\device\TrueTypeFontUtil::jclinit();

