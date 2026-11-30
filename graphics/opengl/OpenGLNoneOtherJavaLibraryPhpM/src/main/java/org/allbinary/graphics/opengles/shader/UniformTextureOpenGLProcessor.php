<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\opengles\shader;

class UniformTextureOpenGLProcessor extends \org\allbinary\graphics\opengles\shader\OpenGLObject3dProcessor {
    public static $jci_UniformTextureOpenGLProcessor = false;

    public static function jclinit() {
        if (self::$jci_UniformTextureOpenGLProcessor) {
            return;
        }
        self::$jci_UniformTextureOpenGLProcessor = true;
    }

    public function initFields_UniformTextureOpenGLProcessor() {
        return $this;
    }
    public function jinit_UniformTextureOpenGLProcessor_2($shaderComposite, $handleIndex) {
        $this->jinit_OpenGLObject3dProcessor_0();
        $this->initFields_UniformTextureOpenGLProcessor();
        return $this;
    }
    public function process_3($gl, $unused, $index) {
    }
}

\org\allbinary\graphics\opengles\shader\UniformTextureOpenGLProcessor::jclinit();

