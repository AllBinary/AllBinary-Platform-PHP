<?php
// Generated Code Do Not Modify
namespace org\allbinary\device;

class NullGL10 extends \java\lang\Object_ implements \javax\microedition\khronos\opengles\GL10 {
    public static $jci_NullGL10 = false;
    public static $NULL_GL10 = null;

    public static function jclinit() {
        if (self::$jci_NullGL10) {
            return;
        }
        self::$jci_NullGL10 = true;
        self::$NULL_GL10 = (new \org\allbinary\device\NullGL10())->jinit_NullGL10_0();
    }

    public function initFields_NullGL10() {
        return $this;
    }

    public function jinit_NullGL10_0() {
        $this->jinit_Object_0();
        $this->initFields_NullGL10();
        return $this;
    }
    public function glActiveTexture_1($texture) {
        return;
    }
    public function glAlphaFunc_2($func, $ref) {
        return;
    }
    public function glBindTexture_2($target, $texture) {
        return;
    }
    public function glBlendFunc_2($sfactor, $dfactor) {
        return;
    }
    public function glClear_1($mask) {
        return;
    }
    public function glClearColor_4($red, $green, $blue, $alpha) {
        return;
    }
    public function glClearDepthf_1($depth) {
        return;
    }
    public function glClearStencil_1($s) {
        return;
    }
    public function glClientActiveTexture_1($texture) {
        return;
    }
    public function glColor4f_4($red, $green, $blue, $alpha) {
        return;
    }
    public function glColorMask_4($red, $green, $blue, $alpha) {
        return;
    }
    public function glColorPointer_4($size, $type, $stride, $pointer) {
        return;
    }
    public function glCompressedTexImage2D_8($target, $level, $internalformat, $width, $height, $border, $imageSize, $data) {
        return;
    }
    public function glCompressedTexSubImage2D_9($target, $level, $xoffset, $yoffset, $width, $height, $format, $imageSize, $data) {
        return;
    }
    public function glCopyTexImage2D_8($target, $level, $internalformat, $x, $y, $width, $height, $border) {
        return;
    }
    public function glCopyTexSubImage2D_8($target, $level, $xoffset, $yoffset, $x, $y, $width, $height) {
        return;
    }
    public function glCullFace_1($mode) {
        return;
    }
    public function glDeleteTextures_3($n, $textures, $offset) {
        return;
    }
    public function glDeleteTextures_2($n, $textures) {
        return;
    }
    public function glDepthFunc_1($func) {
        return;
    }
    public function glDepthMask_1($flag) {
        return;
    }
    public function glDepthRangef_2($zNear, $zFar) {
        return;
    }
    public function glDisable_1($cap) {
        return;
    }
    public function glDisableClientState_1($array) {
        return;
    }
    public function glDrawArrays_3($mode, $first, $count) {
        return;
    }
    public function glDrawElements_4($mode, $count, $type, $indices) {
        return;
    }
    public function glEnable_1($cap) {
        return;
    }
    public function glEnableClientState_1($array) {
        return;
    }
    public function glFinish_0() {
        return;
    }
    public function glFlush_0() {
        return;
    }
    public function glFogf_2($pname, $param) {
        return;
    }
    public function glFogfv_3($pname, $params, $offset) {
        return;
    }
    public function glFogfv_2($pname, $params) {
        return;
    }
    public function glFrontFace_1($mode) {
        return;
    }
    public function glFrustumf_6($left, $right, $bottom, $top, $zNear, $zFar) {
        return;
    }
    public function glGenTextures_3($n, $textures, $offset) {
        return;
    }
    public function glGenTextures_2($n, $textures) {
        return;
    }
    public function glGetError_0() {
        return 0;
    }
    public function glGetIntegerv_3($pname, $params, $offset) {
        return;
    }
    public function glGetIntegerv_2($pname, $params) {
        return;
    }
    public function glGetString_1($name) {
        return \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
    }
    public function glHint_2($target, $mode) {
        return;
    }
    public function glLightModelf_2($pname, $param) {
        return;
    }
    public function glLightModelfv_3($pname, $params, $offset) {
        return;
    }
    public function glLightModelfv_2($pname, $params) {
        return;
    }
    public function glLightf_3($light, $pname, $param) {
        return;
    }
    public function glLightfv_4($light, $pname, $params, $offset) {
        return;
    }
    public function glLightfv_3($light, $pname, $params) {
        return;
    }
    public function glLineWidth_1($width) {
        return;
    }
    public function glLoadIdentity_0() {
        return;
    }
    public function glLoadMatrixf_2($m, $offset) {
        return;
    }
    public function glLoadMatrixf_1($m) {
        return;
    }
    public function glLogicOp_1($opcode) {
        return;
    }
    public function glMaterialf_3($face, $pname, $param) {
        return;
    }
    public function glMaterialfv_4($face, $pname, $params, $offset) {
        return;
    }
    public function glMaterialfv_3($face, $pname, $params) {
        return;
    }
    public function glMatrixMode_1($mode) {
        return;
    }
    public function glMultMatrixf_2($m, $offset) {
        return;
    }
    public function glMultMatrixf_1($m) {
        return;
    }
    public function glMultiTexCoord4f_5($target, $s, $t, $r, $q) {
        return;
    }
    public function glNormal3f_3($nx, $ny, $nz) {
        return;
    }
    public function glNormalPointer_3($type, $stride, $pointer) {
        return;
    }
    public function glOrthof_6($left, $right, $bottom, $top, $zNear, $zFar) {
        return;
    }
    public function glPixelStorei_2($pname, $param) {
        return;
    }
    public function glPointSize_1($size) {
        return;
    }
    public function glPolygonOffset_2($factor, $units) {
        return;
    }
    public function glPopMatrix_0() {
        return;
    }
    public function glPushMatrix_0() {
        return;
    }
    public function glReadPixels_7($x, $y, $width, $height, $format, $type, $pixels) {
        return;
    }
    public function glRotatef_4($angle, $x, $y, $z) {
        return;
    }
    public function glRotatex_4($angle, $x, $y, $z) {
        return;
    }
    public function glSampleCoverage_2($value, $invert) {
        return;
    }
    public function glScalef_3($x, $y, $z) {
        return;
    }
    public function glScalex_3($x, $y, $z) {
        return;
    }
    public function glScissor_4($x, $y, $width, $height) {
        return;
    }
    public function glShadeModel_1($mode) {
        return;
    }
    public function glStencilFunc_3($func, $ref, $mask) {
        return;
    }
    public function glStencilMask_1($mask) {
        return;
    }
    public function glStencilOp_3($fail, $zfail, $zpass) {
        return;
    }
    public function glTexCoordPointer_4($size, $type, $stride, $pointer) {
        return;
    }
    public function glTexEnvf_3($target, $pname, $param) {
        return;
    }
    public function glTexEnvfv_4($target, $pname, $params, $offset) {
        return;
    }
    public function glTexEnvfv_3($target, $pname, $params) {
        return;
    }
    public function glTexImage2D_9($target, $level, $internalformat, $width, $height, $border, $format, $type, $pixels) {
        return;
    }
    public function glTexParameterf_3($target, $pname, $param) {
        return;
    }
    public function glTexParameteri_3($target, $pname, $param) {
        return;
    }
    public function glTexSubImage2D_9($target, $level, $xoffset, $yoffset, $width, $height, $format, $type, $pixels) {
        return;
    }
    public function glTranslatef_3($x, $y, $z) {
        return;
    }
    public function glVertexPointer_4($size, $type, $stride, $pointer) {
        return;
    }
    public function glViewport_4($x, $y, $width, $height) {
        return;
    }
    public function glBegin_1($i) {
        return;
    }
    public function glEnd_0() {
        return;
    }
    public function glVertex3f_3($f, $f2, $f3) {
        return;
    }
    public function glPolygonMode_2($i, $i1) {
        return;
    }
}

\org\allbinary\device\NullGL10::jclinit();

