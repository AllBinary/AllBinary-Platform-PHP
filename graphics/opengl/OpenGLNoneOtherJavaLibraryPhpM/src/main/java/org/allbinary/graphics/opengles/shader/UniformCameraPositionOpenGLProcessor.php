<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\opengles\shader;

class UniformCameraPositionOpenGLProcessor extends \org\allbinary\graphics\opengles\shader\OpenGLObject3dProcessor {
    public static $jci_UniformCameraPositionOpenGLProcessor = false;

    public static function jclinit() {
        if (self::$jci_UniformCameraPositionOpenGLProcessor) {
            return;
        }
        self::$jci_UniformCameraPositionOpenGLProcessor = true;
    }

    public function initFields_UniformCameraPositionOpenGLProcessor() {
        return $this;
    }
    public function jinit_UniformCameraPositionOpenGLProcessor_2($shaderComposite, $handleIndex) {
        $this->jinit_OpenGLObject3dProcessor_0();
        $this->initFields_UniformCameraPositionOpenGLProcessor();
        return $this;
    }
    public function process_2($gl, $anyType) {
    }
}

\org\allbinary\graphics\opengles\shader\UniformCameraPositionOpenGLProcessor::jclinit();

