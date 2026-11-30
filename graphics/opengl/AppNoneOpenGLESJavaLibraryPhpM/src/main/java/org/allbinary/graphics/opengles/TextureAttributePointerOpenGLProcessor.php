<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\opengles;

class TextureAttributePointerOpenGLProcessor extends \org\allbinary\graphics\threed\min3d\renderer\processor\ObjectThreedOpenGLProcessor {
    public static $jci_TextureAttributePointerOpenGLProcessor = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_TextureAttributePointerOpenGLProcessor) {
            return;
        }
        self::$jci_TextureAttributePointerOpenGLProcessor = true;
        self::$instance = (new \org\allbinary\graphics\opengles\TextureAttributePointerOpenGLProcessor())->jinit_TextureAttributePointerOpenGLProcessor_0();
    }

    public function initFields_TextureAttributePointerOpenGLProcessor() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_TextureAttributePointerOpenGLProcessor_0() {
        $this->jinit_ObjectThreedOpenGLProcessor_0();
        $this->initFields_TextureAttributePointerOpenGLProcessor();
        return $this;
    }
    public function process_2($gl, $anyType) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
}

\org\allbinary\graphics\opengles\TextureAttributePointerOpenGLProcessor::jclinit();

