<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\opengles;

class VertexAttributePointerOpenGLProcessor extends \org\allbinary\graphics\threed\min3d\renderer\processor\ObjectThreedOpenGLProcessor {
    public static $jci_VertexAttributePointerOpenGLProcessor = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_VertexAttributePointerOpenGLProcessor) {
            return;
        }
        self::$jci_VertexAttributePointerOpenGLProcessor = true;
        self::$instance = (new \org\allbinary\graphics\opengles\VertexAttributePointerOpenGLProcessor())->jinit_VertexAttributePointerOpenGLProcessor_0();
    }

    public function initFields_VertexAttributePointerOpenGLProcessor() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_VertexAttributePointerOpenGLProcessor_0() {
        $this->jinit_ObjectThreedOpenGLProcessor_0();
        $this->initFields_VertexAttributePointerOpenGLProcessor();
        return $this;
    }
    public function process_2($gl, $anyType) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
}

\org\allbinary\graphics\opengles\VertexAttributePointerOpenGLProcessor::jclinit();

