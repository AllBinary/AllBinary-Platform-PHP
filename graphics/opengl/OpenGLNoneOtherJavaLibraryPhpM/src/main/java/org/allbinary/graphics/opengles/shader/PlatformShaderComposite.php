<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\opengles\shader;

class PlatformShaderComposite extends \org\allbinary\graphics\opengles\shader\ShaderComposite {
    public static $jci_PlatformShaderComposite = false;

    public static function jclinit() {
        if (self::$jci_PlatformShaderComposite) {
            return;
        }
        self::$jci_PlatformShaderComposite = true;
    }

    public function initFields_PlatformShaderComposite() {
        return $this;
    }
    public function jinit_PlatformShaderComposite_7($requiresOpenGLVersion, $shaderArray, $compositeShaderUpdater, $shaderInitializer, $modelViewProjection, $colorOpenGLProcessor, $vertexOpenGLProcessor) {
        $this->jinit_ShaderComposite_8($requiresOpenGLVersion, $shaderArray, $compositeShaderUpdater, $shaderInitializer, $modelViewProjection, $colorOpenGLProcessor, $vertexOpenGLProcessor, \org\allbinary\graphics\opengles\NullOpenGLProcessorFactory::getInstance_0());
        $this->initFields_PlatformShaderComposite();
        return $this;
    }
}

\org\allbinary\graphics\opengles\shader\PlatformShaderComposite::jclinit();

