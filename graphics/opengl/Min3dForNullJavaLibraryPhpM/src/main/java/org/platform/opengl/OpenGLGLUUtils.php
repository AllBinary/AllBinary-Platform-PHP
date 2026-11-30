<?php
// Generated Code Do Not Modify
namespace org\platform\opengl;

class OpenGLGLUUtils extends \java\lang\Object_ {
    public static $jci_OpenGLGLUUtils = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_OpenGLGLUUtils) {
            return;
        }
        self::$jci_OpenGLGLUUtils = true;
        self::$instance = (new \org\platform\opengl\OpenGLGLUUtils())->jinit_OpenGLGLUUtils_0();
    }

    public function initFields_OpenGLGLUUtils() {
        return $this;
    }

    public function jinit_OpenGLGLUUtils_0() {
        $this->jinit_Object_0();
        $this->initFields_OpenGLGLUUtils();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function makeByteBuffer_2($bmp, $flip) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function texImage2D_8_GL10_String_int_int_boolean_OpenGLESImage_int_boolean($gl, $glVersion, $target, $level, $generateMipMap, $openGLESImage, $border, $flip) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function texImage2D_8_GL10_String_int_int_boolean_OpenGLBitmap_int_boolean($gl, $glVersion, $target, $level, $generateMipMap, $bitmap, $border, $flip) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function texImage2D_8($a1, $a2, $a3, $a4, $a5, $a6, $a7, $a8) {
        if (\JR::isA($a1, 'GL10') && \JR::isStr($a2) && \JR::isInt($a3) && \JR::isInt($a4) && \JR::isBool($a5) && \JR::isA($a6, 'OpenGLESImage') && \JR::isInt($a7) && \JR::isBool($a8)) {
            return $this->texImage2D_8_GL10_String_int_int_boolean_OpenGLESImage_int_boolean($a1, $a2, $a3, $a4, $a5, $a6, $a7, $a8);
        }
        if (\JR::isA($a1, 'GL10') && \JR::isStr($a2) && \JR::isInt($a3) && \JR::isInt($a4) && \JR::isBool($a5) && \JR::isA($a6, 'OpenGLBitmap') && \JR::isInt($a7) && \JR::isBool($a8)) {
            return $this->texImage2D_8_GL10_String_int_int_boolean_OpenGLBitmap_int_boolean($a1, $a2, $a3, $a4, $a5, $a6, $a7, $a8);
        }
        return $this->texImage2D_8_GL10_String_int_int_boolean_OpenGLESImage_int_boolean($a1, $a2, $a3, $a4, $a5, $a6, $a7, $a8);
    }
}

\org\platform\opengl\OpenGLGLUUtils::jclinit();

