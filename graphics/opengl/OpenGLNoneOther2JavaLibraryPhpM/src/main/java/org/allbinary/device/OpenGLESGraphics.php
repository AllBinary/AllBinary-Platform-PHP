<?php
// Generated Code Do Not Modify
namespace org\allbinary\device;

class OpenGLESGraphics extends \javax\microedition\lcdui\Graphics implements \org\allbinary\image\opengles\OpenGLSurfaceChangedInterface, \org\allbinary\device\GraphicsInterface {
    public $commonStrings = null;
    public $gl = null;
    public static $jci_OpenGLESGraphics = false;

    public static function jclinit() {
        if (self::$jci_OpenGLESGraphics) {
            return;
        }
        self::$jci_OpenGLESGraphics = true;
    }

    public function initFields_OpenGLESGraphics() {
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->gl = \org\allbinary\device\NullGL10::$NULL_GL10;
        return $this;
    }
    public function jinit_OpenGLESGraphics_0() {
        $this->jinit_Graphics_0();
        $this->initFields_OpenGLESGraphics();
        return $this;
    }
    public function updateGL_1($gl) {
    }
    public function set_1($gl) {
    }
    public function init_0() {
    }
    public function update_0() {
    }
    public function setOrthoginalMode_0() {
    }
    public function setCameraMode_0() {
    }
    public function getGl10_0() {
        return $this->gl;
    }
    public function setFontDebug_2($font, $fontDebug) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
}

\org\allbinary\device\OpenGLESGraphics::jclinit();

