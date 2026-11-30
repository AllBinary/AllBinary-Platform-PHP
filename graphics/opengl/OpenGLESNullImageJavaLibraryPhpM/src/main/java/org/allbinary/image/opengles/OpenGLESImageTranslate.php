<?php
// Generated Code Do Not Modify
namespace org\allbinary\image\opengles;

class OpenGLESImageTranslate extends \java\lang\Object_ {
    public static $jci_OpenGLESImageTranslate = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_OpenGLESImageTranslate) {
            return;
        }
        self::$jci_OpenGLESImageTranslate = true;
        self::$instance = (new \org\allbinary\image\opengles\OpenGLESImageTranslate())->jinit_OpenGLESImageTranslate_0();
    }

    public function initFields_OpenGLESImageTranslate() {
        return $this;
    }

    public function jinit_OpenGLESImageTranslate_0() {
        $this->jinit_Object_0();
        $this->initFields_OpenGLESImageTranslate();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function translate_4($gl, $openGLESImage, $x, $y) {
        $openGLESImage->imageProcessor->translate_3($gl, $x, $y);
    }
    public function translate2_2($gl, $openGLESImage) {
    }
}

\org\allbinary\image\opengles\OpenGLESImageTranslate::jclinit();

