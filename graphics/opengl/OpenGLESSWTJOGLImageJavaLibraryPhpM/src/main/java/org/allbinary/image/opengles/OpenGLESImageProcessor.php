<?php
// Generated Code Do Not Modify
namespace org\allbinary\image\opengles;

class OpenGLESImageProcessor extends \java\lang\Object_ {
    public static $jci_OpenGLESImageProcessor = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_OpenGLESImageProcessor) {
            return;
        }
        self::$jci_OpenGLESImageProcessor = true;
        self::$instance = (new \org\allbinary\image\opengles\OpenGLESImageProcessor())->jinit_OpenGLESImageProcessor_0();
    }

    public function initFields_OpenGLESImageProcessor() {
        return $this;
    }

    public function jinit_OpenGLESImageProcessor_0() {
        $this->jinit_Object_0();
        $this->initFields_OpenGLESImageProcessor();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function translate_3($gl, $translateX, $translateY) {
        $gl->glTranslatef_3($translateX, $translateY, 0);
    }
    public function rotate_2($gl, $angle) {
        $gl->glRotatef_4((-$angle), 0, 0, 1);
    }
    public function scale_3($gl, $scaleX, $scaleY) {
        $gl->glScalef_3($scaleX, $scaleY, 1);
    }
    public function colorMask_5($gl, $red, $green, $blue, $alpha) {
    }
}

\org\allbinary\image\opengles\OpenGLESImageProcessor::jclinit();

