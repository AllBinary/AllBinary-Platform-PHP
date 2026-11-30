<?php
// Generated Code Do Not Modify
namespace org\allbinary\image\opengles;

class OpenGLESImageDraw extends \java\lang\Object_ {
    public static $jci_OpenGLESImageDraw = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_OpenGLESImageDraw) {
            return;
        }
        self::$jci_OpenGLESImageDraw = true;
        self::$instance = (new \org\allbinary\image\opengles\OpenGLESImageDraw())->jinit_OpenGLESImageDraw_0();
    }

    public function initFields_OpenGLESImageDraw() {
        return $this;
    }

    public function jinit_OpenGLESImageDraw_0() {
        $this->jinit_Object_0();
        $this->initFields_OpenGLESImageDraw();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function drawRegion_9($gl, $viewHeight, $x_src, $y_src, $width, $height, $x, $y, $z) {
    }
    public function draw_4($gl, $x, $y, $z) {
    }
}

\org\allbinary\image\opengles\OpenGLESImageDraw::jclinit();

