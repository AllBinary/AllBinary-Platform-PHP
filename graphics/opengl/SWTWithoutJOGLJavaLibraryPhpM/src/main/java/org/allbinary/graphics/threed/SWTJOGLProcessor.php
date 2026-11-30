<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\threed;

class SWTJOGLProcessor extends \java\lang\Object_ implements \java\lang\Runnable {
    public $glHolder = null;
    public static $jci_SWTJOGLProcessor = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_SWTJOGLProcessor) {
            return;
        }
        self::$jci_SWTJOGLProcessor = true;
        self::$instance = (new \org\allbinary\graphics\threed\SWTJOGLProcessor())->jinit_SWTJOGLProcessor_0();
    }

    public function initFields_SWTJOGLProcessor() {
        $this->glHolder = (new \org\allbinary\graphics\threed\SWTJOGLProcessor_SWTJOGLProcessor_Anon_glHolder_1())->jinit_SWTJOGLProcessor_SWTJOGLProcessor_Anon_glHolder_1_0();
        return $this;
    }

    public function jinit_SWTJOGLProcessor_0() {
        $this->jinit_Object_0();
        $this->initFields_SWTJOGLProcessor();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function init_2($display, $comp) {
    }
    public function isHolderCreated_0() {
        return $this->glHolder->isCreated;
    }
    public function setRenderer_1($renderer) {
    }
    public function isJOGL_0() {
        return false;
    }
    public function createSurface_0() {
    }
    public function onSurfaceCreated_0() {
    }
    public function onSurfaceChangedForEvent_1($event) {
    }
    public function onSurfaceChanged_0() {
    }
    public function onSurfaceChangedWH_2($width, $height) {
    }
    public function addListener_0() {
    }
    public function addListeners_1($midlet) {
    }
    public function run_0() {
    }
    public function clear_0() {
    }
    public function setCustom_3($width, $height, $ratio) {
    }
    public function setRatioProcessor_1($ratioProcessor) {
    }
    public function charWidth_2($font, $ch) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function charsWidth_4($font, $ch, $offset, $length) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function stringWidth_2($font, $str) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function substringWidth_4($font, $str, $offset, $len) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
}

class SWTJOGLProcessor_SWTJOGLProcessor_Anon_glHolder_1 extends \org\allbinary\graphics\threed\GLHolder {
    public static $jci_SWTJOGLProcessor_SWTJOGLProcessor_Anon_glHolder_1 = false;

    public static function jclinit() {
        if (self::$jci_SWTJOGLProcessor_SWTJOGLProcessor_Anon_glHolder_1) {
            return;
        }
        self::$jci_SWTJOGLProcessor_SWTJOGLProcessor_Anon_glHolder_1 = true;
    }

    public function initFields_SWTJOGLProcessor_SWTJOGLProcessor_Anon_glHolder_1() {
        return $this;
    }
        public function jinit_SWTJOGLProcessor_SWTJOGLProcessor_Anon_glHolder_1_0() {
            $this->jinit_GLHolder_0();
            $this->initFields_SWTJOGLProcessor_SWTJOGLProcessor_Anon_glHolder_1();
            return $this;
        }
        public function run_1_Any($renderer) {
        }
    public function run_1_AllBinaryRendererBase2($a1) {
        return parent::run_1_AllBinaryRendererBase2($a1);
    }
    public function run_1($a1) {
        if (\JR::isA($a1, 'AllBinaryRendererBase2')) {
            return $this->run_1_AllBinaryRendererBase2($a1);
        }
        return $this->run_1_Any($a1);
    }
}

\org\allbinary\graphics\threed\SWTJOGLProcessor::jclinit();
\org\allbinary\graphics\threed\SWTJOGLProcessor_SWTJOGLProcessor_Anon_glHolder_1::jclinit();

