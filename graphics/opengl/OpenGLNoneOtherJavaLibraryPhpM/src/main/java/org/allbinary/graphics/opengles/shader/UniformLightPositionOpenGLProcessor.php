<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\opengles\shader;

class UniformLightPositionOpenGLProcessor extends \org\allbinary\graphics\opengles\shader\OpenGLObject3dProcessor {
    public static $jci_UniformLightPositionOpenGLProcessor = false;

    public static function jclinit() {
        if (self::$jci_UniformLightPositionOpenGLProcessor) {
            return;
        }
        self::$jci_UniformLightPositionOpenGLProcessor = true;
    }

    public function initFields_UniformLightPositionOpenGLProcessor() {
        return $this;
    }
    public function jinit_UniformLightPositionOpenGLProcessor_2($shaderComposite, $handleIndex) {
        $this->jinit_OpenGLObject3dProcessor_0();
        $this->initFields_UniformLightPositionOpenGLProcessor();
        return $this;
    }
    public function process_2($gl, $unused) {
    }
}

\org\allbinary\graphics\opengles\shader\UniformLightPositionOpenGLProcessor::jclinit();

