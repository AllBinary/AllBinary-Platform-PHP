<?php
// Generated Code Do Not Modify
namespace org\allbinary\opengles;

class JOGL11 extends \org\allbinary\opengles\JOGL10 implements \javax\microedition\khronos\opengles\GL11 {
    public $gl11 = null;
    public static $jci_JOGL11 = false;

    public static function jclinit() {
        if (self::$jci_JOGL11) {
            return;
        }
        self::$jci_JOGL11 = true;
    }

    public function initFields_JOGL11() {
        return $this;
    }
    public function jinit_JOGL11_1($gl) {
        $this->jinit_JOGL11_2($gl, $gl);
        return $this;
    }
    public function jinit_JOGL11_2($gl, $gl2) {
        $this->jinit_JOGL10_2($gl, $gl2);
        $this->initFields_JOGL11();
        $this->gl11 = $this->getJOGLGL_0();
        return $this;
    }
    public function glBindBuffer_2($target, $buffer) {
        $this->gl11->glBindBuffer_2($target, $buffer);
    }
    public function glBufferData_4($target, $size, $data, $usage) {
        $this->gl11->glBufferData_4($target, $size, $data, $usage);
    }
    public function glBufferSubData_4($target, $offset, $size, $data) {
        $this->gl11->glBufferSubData_4($target, $offset, $size, $data);
    }
    public function glClipPlanef_3($plane, $equation, $offset) {
        $this->gl11->glClipPlanef_3($plane, $equation, $offset);
    }
    public function glClipPlanef_2($plane, $equation) {
        $this->gl11->glClipPlanef_2($plane, $equation);
    }
    public function glColor4ub_4($red, $green, $blue, $alpha) {
        $this->gl11->glColor4ub_4($red, $green, $blue, $alpha);
    }
    public function glColorPointer_4_int_int_int_int($size, $type, $stride, $offset) {
        $this->gl11->glColorPointer_4($size, $type, $stride, $offset);
    }
    public function glDeleteBuffers_3($n, $buffers, $offset) {
        $this->gl11->glDeleteBuffers_3($n, $buffers, $offset);
    }
    public function glDeleteBuffers_2($n, $buffers) {
        $this->gl11->glDeleteBuffers_2($n, $buffers);
    }
    public function glDrawElements_4_int_int_int_int($mode, $count, $type, $offset) {
        $this->gl11->glDrawElements_4($mode, $count, $type, $offset);
    }
    public function glGenBuffers_3($n, $buffers, $offset) {
        $this->gl11->glGenBuffers_3($n, $buffers, $offset);
    }
    public function glGenBuffers_2($n, $buffers) {
        $this->gl11->glGenBuffers_2($n, $buffers);
    }
    public function glGetBufferParameteriv_4($target, $pname, $params, $offset) {
        $this->gl11->glGetBufferParameteriv_4($target, $pname, $params, $offset);
    }
    public function glGetBufferParameteriv_3($target, $pname, $params) {
        $this->gl11->glGetBufferParameteriv_3($target, $pname, $params);
    }
    public function glGetClipPlanef_3($pname, $eqn, $offset) {
        $this->gl11->glGetClipPlanef_3($pname, $eqn, $offset);
    }
    public function glGetClipPlanef_2($pname, $eqn) {
        $this->gl11->glGetClipPlanef_2($pname, $eqn);
    }
    public function glGetFloatv_3($pname, $params, $offset) {
        $this->gl11->glGetFloatv_3($pname, $params, $offset);
    }
    public function glGetFloatv_2($pname, $params) {
        $this->gl11->glGetFloatv_2($pname, $params);
    }
    public function glGetLightfv_4($light, $pname, $params, $offset) {
        $this->gl11->glGetLightfv_4($light, $pname, $params, $offset);
    }
    public function glGetLightfv_3($light, $pname, $params) {
        $this->gl11->glGetLightfv_3($light, $pname, $params);
    }
    public function glGetMaterialfv_4($face, $pname, $params, $offset) {
        $this->gl11->glGetMaterialfv_4($face, $pname, $params, $offset);
    }
    public function glGetMaterialfv_3($face, $pname, $params) {
        $this->gl11->glGetMaterialfv_3($face, $pname, $params);
    }
    public function glGetTexEnviv_4($env, $pname, $params, $offset) {
        $this->gl11->glGetTexEnviv_4($env, $pname, $params, $offset);
    }
    public function glGetTexEnviv_3($env, $pname, $params) {
        $this->gl11->glGetTexEnviv_3($env, $pname, $params);
    }
    public function glGetTexParameterfv_4($target, $pname, $params, $offset) {
        $this->gl11->glGetTexParameterfv_4($target, $pname, $params, $offset);
    }
    public function glGetTexParameterfv_3($target, $pname, $params) {
        $this->gl11->glGetTexParameterfv_3($target, $pname, $params);
    }
    public function glGetTexParameteriv_4($target, $pname, $params, $offset) {
        $this->gl11->glGetTexParameteriv_4($target, $pname, $params, $offset);
    }
    public function glGetTexParameteriv_3($target, $pname, $params) {
        $this->gl11->glGetTexParameteriv_3($target, $pname, $params);
    }
    public function glIsBuffer_1($buffer) {
        return $this->gl11->glIsBuffer_1($buffer);
    }
    public function glIsEnabled_1($cap) {
        return $this->gl11->glIsEnabled_1($cap);
    }
    public function glIsTexture_1($texture) {
        return $this->gl11->glIsTexture_1($texture);
    }
    public function glNormalPointer_3_int_int_int($type, $stride, $offset) {
        $this->gl11->glNormalPointer_3($type, $stride, $offset);
    }
    public function glPointParameterf_2($pname, $param) {
        $this->gl11->glPointParameterf_2($pname, $param);
    }
    public function glPointParameterfv_3($pname, $params, $offset) {
        $this->gl11->glPointParameterfv_3($pname, $params, $offset);
    }
    public function glPointParameterfv_2($pname, $params) {
        $this->gl11->glPointParameterfv_2($pname, $params);
    }
    public function glTexCoordPointer_4_int_int_int_int($size, $type, $stride, $offset) {
        $this->gl11->glTexCoordPointer_4($size, $type, $stride, $offset);
    }
    public function glTexEnvi_3($target, $pname, $param) {
        $this->gl11->glTexEnvi_3($target, $pname, $param);
    }
    public function glTexEnviv_4($target, $pname, $params, $offset) {
        $this->gl11->glTexEnviv_4($target, $pname, $params, $offset);
    }
    public function glTexEnviv_3($target, $pname, $params) {
        $this->gl11->glTexEnviv_3($target, $pname, $params);
    }
    public function glTexParameterfv_4($target, $pname, $params, $offset) {
        $this->gl11->glTexParameterfv_4($target, $pname, $params, $offset);
    }
    public function glTexParameterfv_3($target, $pname, $params) {
        $this->gl11->glTexParameterfv_3($target, $pname, $params);
    }
    public function glTexParameteri_3($target, $pname, $param) {
        $this->gl11->glTexParameteri_3($target, $pname, $param);
    }
    public function glTexParameteriv_4($target, $pname, $params, $offset) {
        $this->gl11->glTexParameteriv_4($target, $pname, $params, $offset);
    }
    public function glTexParameteriv_3($target, $pname, $params) {
        $this->gl11->glTexParameteriv_3($target, $pname, $params);
    }
    public function glTexParameterxv_4($target, $pname, $params, $offset) {
        $this->gl11->glTexParameteriv_4($target, $pname, $params, $offset);
    }
    public function glVertexPointer_4_int_int_int_int($size, $type, $stride, $offset) {
        $this->gl11->glVertexPointer_4($size, $type, $stride, $offset);
    }
    public function glColorPointer_4_int_int_int_Buffer($a1, $a2, $a3, $a4) {
        return parent::glColorPointer_4($a1, $a2, $a3, $a4);
    }
    public function glColorPointer_4($a1, $a2, $a3, $a4) {
        if (\JR::isInt($a1) && \JR::isInt($a2) && \JR::isInt($a3) && \JR::isInt($a4)) {
            return $this->glColorPointer_4_int_int_int_int($a1, $a2, $a3, $a4);
        }
        if (\JR::isInt($a1) && \JR::isInt($a2) && \JR::isInt($a3) && \JR::isA($a4, 'Buffer')) {
            return $this->glColorPointer_4_int_int_int_Buffer($a1, $a2, $a3, $a4);
        }
        return $this->glColorPointer_4_int_int_int_int($a1, $a2, $a3, $a4);
    }
    public function glDrawElements_4_int_int_int_Buffer($a1, $a2, $a3, $a4) {
        return parent::glDrawElements_4($a1, $a2, $a3, $a4);
    }
    public function glDrawElements_4($a1, $a2, $a3, $a4) {
        if (\JR::isInt($a1) && \JR::isInt($a2) && \JR::isInt($a3) && \JR::isInt($a4)) {
            return $this->glDrawElements_4_int_int_int_int($a1, $a2, $a3, $a4);
        }
        if (\JR::isInt($a1) && \JR::isInt($a2) && \JR::isInt($a3) && \JR::isA($a4, 'Buffer')) {
            return $this->glDrawElements_4_int_int_int_Buffer($a1, $a2, $a3, $a4);
        }
        return $this->glDrawElements_4_int_int_int_int($a1, $a2, $a3, $a4);
    }
    public function glNormalPointer_3_int_int_Buffer($a1, $a2, $a3) {
        return parent::glNormalPointer_3($a1, $a2, $a3);
    }
    public function glNormalPointer_3($a1, $a2, $a3) {
        if (\JR::isInt($a1) && \JR::isInt($a2) && \JR::isInt($a3)) {
            return $this->glNormalPointer_3_int_int_int($a1, $a2, $a3);
        }
        if (\JR::isInt($a1) && \JR::isInt($a2) && \JR::isA($a3, 'Buffer')) {
            return $this->glNormalPointer_3_int_int_Buffer($a1, $a2, $a3);
        }
        return $this->glNormalPointer_3_int_int_int($a1, $a2, $a3);
    }
    public function glTexCoordPointer_4_int_int_int_Buffer($a1, $a2, $a3, $a4) {
        return parent::glTexCoordPointer_4($a1, $a2, $a3, $a4);
    }
    public function glTexCoordPointer_4($a1, $a2, $a3, $a4) {
        if (\JR::isInt($a1) && \JR::isInt($a2) && \JR::isInt($a3) && \JR::isInt($a4)) {
            return $this->glTexCoordPointer_4_int_int_int_int($a1, $a2, $a3, $a4);
        }
        if (\JR::isInt($a1) && \JR::isInt($a2) && \JR::isInt($a3) && \JR::isA($a4, 'Buffer')) {
            return $this->glTexCoordPointer_4_int_int_int_Buffer($a1, $a2, $a3, $a4);
        }
        return $this->glTexCoordPointer_4_int_int_int_int($a1, $a2, $a3, $a4);
    }
    public function glVertexPointer_4_int_int_int_Buffer($a1, $a2, $a3, $a4) {
        return parent::glVertexPointer_4($a1, $a2, $a3, $a4);
    }
    public function glVertexPointer_4($a1, $a2, $a3, $a4) {
        if (\JR::isInt($a1) && \JR::isInt($a2) && \JR::isInt($a3) && \JR::isInt($a4)) {
            return $this->glVertexPointer_4_int_int_int_int($a1, $a2, $a3, $a4);
        }
        if (\JR::isInt($a1) && \JR::isInt($a2) && \JR::isInt($a3) && \JR::isA($a4, 'Buffer')) {
            return $this->glVertexPointer_4_int_int_int_Buffer($a1, $a2, $a3, $a4);
        }
        return $this->glVertexPointer_4_int_int_int_int($a1, $a2, $a3, $a4);
    }
}

\org\allbinary\opengles\JOGL11::jclinit();

