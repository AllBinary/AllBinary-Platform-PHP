<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\opengles\vbo;

class TextureAttributePointerVBOOpenGLProcessor extends \org\allbinary\graphics\threed\min3d\renderer\processor\ObjectThreedOpenGLProcessor {
    public static $jci_TextureAttributePointerVBOOpenGLProcessor = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_TextureAttributePointerVBOOpenGLProcessor) {
            return;
        }
        self::$jci_TextureAttributePointerVBOOpenGLProcessor = true;
        self::$instance = (new \org\allbinary\graphics\opengles\vbo\TextureAttributePointerVBOOpenGLProcessor())->jinit_TextureAttributePointerVBOOpenGLProcessor_0();
    }

    public function initFields_TextureAttributePointerVBOOpenGLProcessor() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_TextureAttributePointerVBOOpenGLProcessor_0() {
        $this->jinit_ObjectThreedOpenGLProcessor_0();
        $this->initFields_TextureAttributePointerVBOOpenGLProcessor();
        return $this;
    }
    public function process_2($gl, $anyType) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
}

\org\allbinary\graphics\opengles\vbo\TextureAttributePointerVBOOpenGLProcessor::jclinit();

