<?php
// Generated Code Do Not Modify
namespace org\allbinary\opengles;

class JOGL10 extends \java\lang\Object_ implements \javax\microedition\khronos\opengles\GL10 {
    public $RED = null;
    public $GREEN = null;
    public $BLUE = null;
    public $ALPHA = null;
    public $PNAME = null;
    public $_PNAME = null;
    public $PARAM = null;
    public $PARAMS = null;
    public $LIGHT = null;
    public $FACE = null;
    public $TARGET = null;
    public $gl10 = null;
    public $glu = null;
    public $GL_LINE = 0;
    public $GL_QUAD_STRIP = 0;
    public static $jci_JOGL10 = false;

    public static function jclinit() {
        if (self::$jci_JOGL10) {
            return;
        }
        self::$jci_JOGL10 = true;
    }

    public function initFields_JOGL10() {
        $this->RED = 'red: ';
        $this->GREEN = ' green: ';
        $this->BLUE = ' blue: ';
        $this->ALPHA = ' alpha: ';
        $this->PNAME = 'pname: ';
        $this->_PNAME = ' pname: ';
        $this->PARAM = ' param: ';
        $this->PARAMS = ' params: ';
        $this->LIGHT = 'light: ';
        $this->FACE = 'face: ';
        $this->TARGET = 'target: ';
        return $this;
    }
    public function jinit_JOGL10_2($gl, $gl2) {
        $this->jinit_Object_0();
        $this->initFields_JOGL10();
        $this->gl10 = $gl2;
        $this->glu = \com\jogamp\opengl\glu\GLU::createGLU_1($this->gl10);
        $this->GL_LINE = \com\jogamp\opengl\GL2::$GL_LINE;
        $this->GL_QUAD_STRIP = \com\jogamp\opengl\GL2::$GL_QUAD_STRIP;
        return $this;
    }
    public function getJOGLGL_0() {
        return $this->gl10;
    }
    public function glActiveTexture_1($texture) {
        $this->gl10->glActiveTexture_1($texture);
    }
    public function glAlphaFunc_2($func, $ref) {
        $this->gl10->glAlphaFunc_2($func, $ref);
    }
    public function glBindTexture_2($target, $texture) {
        $this->gl10->glBindTexture_2($target, $texture);
    }
    public function glBlendFunc_2($sfactor, $dfactor) {
        $this->gl10->glBlendFunc_2($sfactor, $dfactor);
    }
    public function glClear_1($mask) {
        $this->gl10->glClear_1($mask);
    }
    public function glClearColor_4($red, $green, $blue, $alpha) {
        $this->gl10->glClearColor_4($red, $green, $blue, $alpha);
    }
    public function glClearDepthf_1($depth) {
        $this->gl10->glClearDepthf_1($depth);
    }
    public function glClearStencil_1($s) {
        $this->gl10->glClearStencil_1($s);
    }
    public function glClientActiveTexture_1($texture) {
        $this->gl10->glClientActiveTexture_1($texture);
    }
    public function glColor4f_4($red, $green, $blue, $alpha) {
        $this->gl10->glColor4f_4($red, $green, $blue, $alpha);
    }
    public function glColorMask_4($red, $green, $blue, $alpha) {
        $this->gl10->glColorMask_4($red, $green, $blue, $alpha);
    }
    public function glColorPointer_4($size, $type, $stride, $pointer) {
        $this->gl10->glColorPointer_4($size, $type, $stride, $pointer);
    }
    public function glCompressedTexImage2D_8($target, $level, $internalformat, $width, $height, $border, $imageSize, $data) {
        $this->gl10->glCompressedTexImage2D_8($target, $level, $internalformat, $width, $height, $border, $imageSize, $data);
    }
    public function glCompressedTexSubImage2D_9($target, $level, $xoffset, $yoffset, $width, $height, $format, $imageSize, $data) {
        $this->gl10->glCompressedTexSubImage2D_9($target, $level, $xoffset, $yoffset, $width, $height, $format, $imageSize, $data);
    }
    public function glCopyTexImage2D_8($target, $level, $internalformat, $x, $y, $width, $height, $border) {
        $this->gl10->glCopyTexImage2D_8($target, $level, $internalformat, $x, $y, $width, $height, $border);
    }
    public function glCopyTexSubImage2D_8($target, $level, $xoffset, $yoffset, $x, $y, $width, $height) {
        $this->gl10->glCopyTexSubImage2D_8($target, $level, $xoffset, $yoffset, $x, $y, $width, $height);
    }
    public function glCullFace_1($mode) {
        $this->gl10->glCullFace_1($mode);
    }
    public function glDeleteTextures_3($n, $textures, $offset) {
        $this->gl10->glDeleteTextures_3($n, $textures, $offset);
    }
    public function glDeleteTextures_2($n, $textures) {
        $this->gl10->glDeleteTextures_2($n, $textures);
    }
    public function glDepthFunc_1($func) {
        $this->gl10->glDepthFunc_1($func);
    }
    public function glDepthMask_1($flag) {
        $this->gl10->glDepthMask_1($flag);
    }
    public function glDepthRangef_2($zNear, $zFar) {
        $this->gl10->glDepthRangef_2($zNear, $zFar);
    }
    public function glDisable_1($cap) {
        $this->gl10->glDisable_1($cap);
    }
    public function glDisableClientState_1($array) {
        $this->gl10->glDisableClientState_1($array);
    }
    public function glDrawArrays_3($mode, $first, $count) {
        $this->gl10->glDrawArrays_3($mode, $first, $count);
    }
    public function glDrawElements_4($mode, $count, $type, $indices) {
        $this->gl10->glDrawElements_4($mode, $count, $type, $indices);
    }
    public function glEnable_1($cap) {
        $this->gl10->glEnable_1($cap);
    }
    public function glEnableClientState_1($array) {
        $this->gl10->glEnableClientState_1($array);
    }
    public function glFinish_0() {
        $this->gl10->glFinish_0();
    }
    public function glFlush_0() {
        $this->gl10->glFlush_0();
    }
    public function glFogf_2($pname, $param) {
        $this->gl10->glFogf_2($pname, $param);
    }
    public function glFogfv_3($pname, $params, $offset) {
        $this->gl10->glFogfv_3($pname, $params, $offset);
    }
    public function glFogfv_2($pname, $params) {
        $this->gl10->glFogfv_2($pname, $params);
    }
    public function glFrontFace_1($mode) {
        $this->gl10->glFrontFace_1($mode);
    }
    public function glFrustumf_6($left, $right, $bottom, $top, $zNear, $zFar) {
        $this->gl10->glFrustumf_6($left, $right, $bottom, $top, $zNear, $zFar);
    }
    public function glGenTextures_3($n, $textures, $offset) {
        $this->gl10->glGenTextures_3($n, $textures, $offset);
    }
    public function glGenTextures_2($n, $textures) {
        $this->gl10->glGenTextures_2($n, $textures);
    }
    public function glGetError_0() {
        return $this->gl10->glGetError_0();
    }
    public function glGetIntegerv_3($pname, $params, $offset) {
        $this->gl10->glGetIntegerv_3($pname, $params, $offset);
    }
    public function glGetIntegerv_2($pname, $params) {
        $this->gl10->glGetIntegerv_2($pname, $params);
    }
    public function glGetString_1($name) {
        return $this->gl10->glGetString_1($name);
    }
    public function glHint_2($target, $mode) {
        $this->gl10->glHint_2($target, $mode);
    }
    public function glLightModelf_2($pname, $param) {
        $this->gl10->glLightModelf_2($pname, $param);
    }
    public function glLightModelfv_3($pname, $params, $offset) {
        $this->gl10->glLightModelfv_3($pname, $params, $offset);
    }
    public function glLightModelfv_2($pname, $params) {
        $this->gl10->glLightModelfv_2($pname, $params);
    }
    public function glLightf_3($light, $pname, $param) {
        $this->gl10->glLightf_3($light, $pname, $param);
    }
    public function glLightfv_4($light, $pname, $params, $offset) {
        $this->gl10->glLightfv_4($light, $pname, $params, $offset);
    }
    public function glLightfv_3($light, $pname, $params) {
        $this->gl10->glLightfv_3($light, $pname, $params);
    }
    public function glLineWidth_1($width) {
        $this->gl10->glLineWidth_1($width);
    }
    public function glLoadIdentity_0() {
        $this->gl10->glLoadIdentity_0();
    }
    public function glLoadMatrixf_2($m, $offset) {
        $this->gl10->glLoadMatrixf_2($m, $offset);
    }
    public function glLoadMatrixf_1($m) {
        $this->gl10->glLoadMatrixf_1($m);
    }
    public function glLogicOp_1($opcode) {
        $this->gl10->glLogicOp_1($opcode);
    }
    public function glMaterialf_3($face, $pname, $param) {
        $this->gl10->glMaterialf_3($face, $pname, $param);
    }
    public function glMaterialfv_4($face, $pname, $params, $offset) {
        $this->gl10->glMaterialfv_4($face, $pname, $params, $offset);
    }
    public function glMaterialfv_3($face, $pname, $params) {
        $this->gl10->glMaterialfv_3($face, $pname, $params);
    }
    public function glMatrixMode_1($mode) {
        $this->gl10->glMatrixMode_1($mode);
    }
    public function glMultMatrixf_2($m, $offset) {
        $this->gl10->glMultMatrixf_2($m, $offset);
    }
    public function glMultMatrixf_1($m) {
        $this->gl10->glMultMatrixf_1($m);
    }
    public function glMultiTexCoord4f_5($target, $s, $t, $r, $q) {
        $this->gl10->glMultiTexCoord4f_5($target, $s, $t, $r, $q);
    }
    public function glNormal3f_3($nx, $ny, $nz) {
        $this->gl10->glNormal3f_3($nx, $ny, $nz);
    }
    public function glNormalPointer_3($type, $stride, $pointer) {
        $this->gl10->glNormalPointer_3($type, $stride, $pointer);
    }
    public function glOrthof_6($left, $right, $bottom, $top, $zNear, $zFar) {
        $this->gl10->glOrthof_6($left, $right, $bottom, $top, $zNear, $zFar);
    }
    public function glPixelStorei_2($pname, $param) {
        $this->gl10->glPixelStorei_2($pname, $param);
    }
    public function glPointSize_1($size) {
        $this->gl10->glPointSize_1($size);
    }
    public function glPolygonOffset_2($factor, $units) {
        $this->gl10->glPolygonOffset_2($factor, $units);
    }
    public function glPopMatrix_0() {
        $this->gl10->glPopMatrix_0();
    }
    public function glPushMatrix_0() {
        $this->gl10->glPushMatrix_0();
    }
    public function glReadPixels_7($x, $y, $width, $height, $format, $type, $pixels) {
        $this->gl10->glReadPixels_7($x, $y, $width, $height, $format, $type, $pixels);
    }
    public function glRotatef_4($angle, $x, $y, $z) {
        $this->gl10->glRotatef_4($angle, $x, $y, $z);
    }
    public function glRotatex_4($angle, $x, $y, $z) {
        $this->gl10->glRotatef_4($angle, $x, $y, $z);
    }
    public function glSampleCoverage_2($value, $invert) {
        $this->gl10->glSampleCoverage_2($value, $invert);
    }
    public function glScalef_3($x, $y, $z) {
        $this->gl10->glScalef_3($x, $y, $z);
    }
    public function glScalex_3($x, $y, $z) {
        $this->gl10->glScalef_3($x, $y, $z);
    }
    public function glScissor_4($x, $y, $width, $height) {
        $this->gl10->glScissor_4($x, $y, $width, $height);
    }
    public function glShadeModel_1($mode) {
        $this->gl10->glShadeModel_1($mode);
    }
    public function glStencilFunc_3($func, $ref, $mask) {
        $this->gl10->glStencilFunc_3($func, $ref, $mask);
    }
    public function glStencilMask_1($mask) {
        $this->gl10->glStencilMask_1($mask);
    }
    public function glStencilOp_3($fail, $zfail, $zpass) {
        $this->gl10->glStencilOp_3($fail, $zfail, $zpass);
    }
    public function glTexCoordPointer_4($size, $type, $stride, $pointer) {
        $this->gl10->glTexCoordPointer_4($size, $type, $stride, $pointer);
    }
    public function glTexEnvf_3($target, $pname, $param) {
        $this->gl10->glTexEnvf_3($target, $pname, $param);
    }
    public function glTexEnvfv_4($target, $pname, $params, $offset) {
        $this->gl10->glTexEnvfv_4($target, $pname, $params, $offset);
    }
    public function glTexEnvfv_3($target, $pname, $params) {
        $this->gl10->glTexEnvfv_3($target, $pname, $params);
    }
    public function glTexImage2D_9($target, $level, $internalformat, $width, $height, $border, $format, $type, $pixels) {
        $this->gl10->glTexImage2D_9($target, $level, $internalformat, $width, $height, $border, $format, $type, $pixels);
    }
    public function glTexParameterf_3($target, $pname, $param) {
        $this->gl10->glTexParameterf_3($target, $pname, $param);
    }
    public function glTexParameteri_3($target, $pname, $param) {
        $this->gl10->glTexParameteri_3($target, $pname, $param);
    }
    public function glTexSubImage2D_9($target, $level, $xoffset, $yoffset, $width, $height, $format, $type, $pixels) {
        $this->gl10->glTexSubImage2D_9($target, $level, $xoffset, $yoffset, $width, $height, $format, $type, $pixels);
    }
    public function glTranslatef_3($x, $y, $z) {
        $this->gl10->glTranslatef_3($x, $y, $z);
    }
    public function glVertexPointer_4($size, $type, $stride, $pointer) {
        $this->gl10->glVertexPointer_4($size, $type, $stride, $pointer);
    }
    public function glViewport_4($x, $y, $width, $height) {
        $this->gl10->glViewport_4($x, $y, $width, $height);
    }
    public function glBegin_1($i) {
        $this->gl10->glBegin_1($i);
    }
    public function glEnd_0() {
        $this->gl10->glEnd_0();
    }
    public function glVertex3f_3($f, $f2, $f3) {
        $this->gl10->glVertex3f_3($f, $f2, $f3);
    }
    public function glPolygonMode_2($i, $i1) {
        $this->gl10->glPolygonMode_2($i, $i1);
    }
}

\org\allbinary\opengles\JOGL10::jclinit();

