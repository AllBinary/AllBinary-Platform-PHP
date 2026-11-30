<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\opengles;

class WithNormalAttributePointerOpenGLProcessor extends \org\allbinary\graphics\threed\min3d\renderer\processor\ObjectThreedOpenGLProcessor {
    public static $jci_WithNormalAttributePointerOpenGLProcessor = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_WithNormalAttributePointerOpenGLProcessor) {
            return;
        }
        self::$jci_WithNormalAttributePointerOpenGLProcessor = true;
        self::$instance = (new \org\allbinary\graphics\opengles\WithNormalAttributePointerOpenGLProcessor())->jinit_WithNormalAttributePointerOpenGLProcessor_0();
    }

    public function initFields_WithNormalAttributePointerOpenGLProcessor() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_WithNormalAttributePointerOpenGLProcessor_0() {
        $this->jinit_ObjectThreedOpenGLProcessor_0();
        $this->initFields_WithNormalAttributePointerOpenGLProcessor();
        return $this;
    }
    public function process_2($gl, $aObject3d) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
}

\org\allbinary\graphics\opengles\WithNormalAttributePointerOpenGLProcessor::jclinit();

