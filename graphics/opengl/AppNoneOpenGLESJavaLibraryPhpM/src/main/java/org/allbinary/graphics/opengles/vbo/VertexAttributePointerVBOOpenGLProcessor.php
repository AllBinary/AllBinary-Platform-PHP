<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\opengles\vbo;

class VertexAttributePointerVBOOpenGLProcessor extends \org\allbinary\graphics\threed\min3d\renderer\processor\ObjectThreedOpenGLProcessor {
    public static $jci_VertexAttributePointerVBOOpenGLProcessor = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_VertexAttributePointerVBOOpenGLProcessor) {
            return;
        }
        self::$jci_VertexAttributePointerVBOOpenGLProcessor = true;
        self::$instance = (new \org\allbinary\graphics\opengles\vbo\VertexAttributePointerVBOOpenGLProcessor())->jinit_VertexAttributePointerVBOOpenGLProcessor_0();
    }

    public function initFields_VertexAttributePointerVBOOpenGLProcessor() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_VertexAttributePointerVBOOpenGLProcessor_0() {
        $this->jinit_ObjectThreedOpenGLProcessor_0();
        $this->initFields_VertexAttributePointerVBOOpenGLProcessor();
        return $this;
    }
    public function process_2($gl, $anyType) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
}

\org\allbinary\graphics\opengles\vbo\VertexAttributePointerVBOOpenGLProcessor::jclinit();

