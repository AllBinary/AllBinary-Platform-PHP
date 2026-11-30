<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\opengles\shader;

class UniformLightColorOpenGLProcessor extends \org\allbinary\graphics\opengles\shader\OpenGLObject3dProcessor {
    public static $jci_UniformLightColorOpenGLProcessor = false;

    public static function jclinit() {
        if (self::$jci_UniformLightColorOpenGLProcessor) {
            return;
        }
        self::$jci_UniformLightColorOpenGLProcessor = true;
    }

    public function initFields_UniformLightColorOpenGLProcessor() {
        return $this;
    }
    public function jinit_UniformLightColorOpenGLProcessor_2($shaderComposite, $handleIndex) {
        $this->jinit_OpenGLObject3dProcessor_0();
        $this->initFields_UniformLightColorOpenGLProcessor();
        return $this;
    }
    public function process_2($gl, $unused) {
    }
}

\org\allbinary\graphics\opengles\shader\UniformLightColorOpenGLProcessor::jclinit();

