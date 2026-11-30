<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\opengles\vbo;

class ColorAttributePointerVBOOpenGLProcessor extends \org\allbinary\graphics\threed\min3d\renderer\processor\ObjectThreedOpenGLProcessor {
    public static $jci_ColorAttributePointerVBOOpenGLProcessor = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ColorAttributePointerVBOOpenGLProcessor) {
            return;
        }
        self::$jci_ColorAttributePointerVBOOpenGLProcessor = true;
        self::$instance = (new \org\allbinary\graphics\opengles\vbo\ColorAttributePointerVBOOpenGLProcessor())->jinit_ColorAttributePointerVBOOpenGLProcessor_0();
    }

    public function initFields_ColorAttributePointerVBOOpenGLProcessor() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_ColorAttributePointerVBOOpenGLProcessor_0() {
        $this->jinit_ObjectThreedOpenGLProcessor_0();
        $this->initFields_ColorAttributePointerVBOOpenGLProcessor();
        return $this;
    }
    public function process_2($gl, $anyType) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
}

\org\allbinary\graphics\opengles\vbo\ColorAttributePointerVBOOpenGLProcessor::jclinit();

