<?php
// Generated Code Do Not Modify
namespace org\platform\opengl;

class OpenGLGLU extends \java\lang\Object_ {
    public static $jci_OpenGLGLU = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_OpenGLGLU) {
            return;
        }
        self::$jci_OpenGLGLU = true;
        self::$instance = (new \org\platform\opengl\OpenGLGLU())->jinit_OpenGLGLU_0();
    }

    public function initFields_OpenGLGLU() {
        return $this;
    }

    public function jinit_OpenGLGLU_0() {
        $this->jinit_Object_0();
        $this->initFields_OpenGLGLU();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function gluLookAt_10($gl, $eyeX, $eyeY, $eyeZ, $centerX, $centerY, $centerZ, $upX, $upY, $upZ) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function gluProject_12($gl, $objX, $objY, $objZ, $model, $modelOffset, $project, $projectOffset, $view, $viewOffset, $win, $winOffset) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function gluUnProject_12($gl, $winX, $winY, $winZ, $model, $modelOffset, $project, $projectOffset, $view, $viewOffset, $obj, $objOffset) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function glFrustumf_7($gl, $lt, $rt, $btm, $top, $zNear, $zFar) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
}

\org\platform\opengl\OpenGLGLU::jclinit();

