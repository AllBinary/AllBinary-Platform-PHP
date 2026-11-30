<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\opengles\shader;

class ShaderComposite extends \java\lang\Object_ {
    public $disableProgramShaderOpenGLProcessor = null;
    public $requiresOpenGLVersion = null;
    public $shaderArray = null;
    public $shaderInitializer = null;
    public $compositeShaderUpdater = null;
    public $modelViewProjection = null;
    public $colorOpenGLProcessor = null;
    public $vertexOpenGLProcessor = null;
    public $useProgramShaderOpenGLProcessor = null;
    public $shaderMatrixOpenGLProcessor = null;
    public $colorEnableVertexAttribArrayOpenGLProcessor = null;
    public $normalEnableVertexAttribArrayOpenGLProcessor = null;
    public $vertexEnableVertexAttribArrayOpenGLProcessor = null;
    public $textureEnableVertexAttribArrayOpenGLProcessor = null;
    public $colorDisableVertexAttribArrayOpenGLProcessor = null;
    public $normalDisableVertexAttribArrayOpenGLProcessor = null;
    public $vertexDisableVertexAttribArrayOpenGLProcessor = null;
    public $textureDisableVertexAttribArrayOpenGLProcessor = null;
    public $uniformLightPositionOpenGLProcessor = null;
    public $uniformLightColorOpenGLProcessor = null;
    public $uniformCameraPositionOpenGLProcessor = null;
    public $uniformTextureUnitOpenGLProcessor = null;
    public $programHandle = 0;
    public static $jci_ShaderComposite = false;

    public static function jclinit() {
        if (self::$jci_ShaderComposite) {
            return;
        }
        self::$jci_ShaderComposite = true;
    }

    public function initFields_ShaderComposite() {
        $this->useProgramShaderOpenGLProcessor = \org\allbinary\graphics\opengles\NullOpenGLProcessorFactory::getInstance_0();
        $this->shaderMatrixOpenGLProcessor = \org\allbinary\graphics\opengles\NullOpenGLProcessorFactory::getInstance_0();
        $this->colorEnableVertexAttribArrayOpenGLProcessor = \org\allbinary\graphics\opengles\NullOpenGLProcessorFactory::getInstance_0();
        $this->normalEnableVertexAttribArrayOpenGLProcessor = \org\allbinary\graphics\opengles\NullOpenGLProcessorFactory::getInstance_0();
        $this->vertexEnableVertexAttribArrayOpenGLProcessor = \org\allbinary\graphics\opengles\NullOpenGLProcessorFactory::getInstance_0();
        $this->textureEnableVertexAttribArrayOpenGLProcessor = \org\allbinary\graphics\opengles\NullOpenGLProcessorFactory::getInstance_0();
        $this->colorDisableVertexAttribArrayOpenGLProcessor = \org\allbinary\graphics\opengles\NullOpenGLProcessorFactory::getInstance_0();
        $this->normalDisableVertexAttribArrayOpenGLProcessor = \org\allbinary\graphics\opengles\NullOpenGLProcessorFactory::getInstance_0();
        $this->vertexDisableVertexAttribArrayOpenGLProcessor = \org\allbinary\graphics\opengles\NullOpenGLProcessorFactory::getInstance_0();
        $this->textureDisableVertexAttribArrayOpenGLProcessor = \org\allbinary\graphics\opengles\NullOpenGLProcessorFactory::getInstance_0();
        $this->uniformLightPositionOpenGLProcessor = \org\allbinary\graphics\opengles\shader\NullOpenGLTextureProcessor::getInstance_0();
        $this->uniformLightColorOpenGLProcessor = \org\allbinary\graphics\opengles\shader\NullOpenGLTextureProcessor::getInstance_0();
        $this->uniformCameraPositionOpenGLProcessor = \org\allbinary\graphics\opengles\shader\NullOpenGLTextureProcessor::getInstance_0();
        $this->uniformTextureUnitOpenGLProcessor = \org\allbinary\graphics\opengles\shader\NullOpenGLTextureProcessor::getInstance_0();
        return $this;
    }
    public function jinit_ShaderComposite_8($requiresOpenGLVersion, $shaderArray, $compositeShaderUpdater, $shaderInitializer, $modelViewProjection, $colorOpenGLProcessor, $vertexOpenGLProcessor, $disableProgramShaderOpenGLProcessor) {
        $this->jinit_Object_0();
        $this->initFields_ShaderComposite();
        $this->requiresOpenGLVersion = $requiresOpenGLVersion;
        $this->shaderArray = $shaderArray;
        $this->shaderInitializer = $shaderInitializer;
        $this->compositeShaderUpdater = $compositeShaderUpdater;
        $this->modelViewProjection = $modelViewProjection;
        $this->colorOpenGLProcessor = $colorOpenGLProcessor;
        $this->vertexOpenGLProcessor = $vertexOpenGLProcessor;
        $this->disableProgramShaderOpenGLProcessor = $disableProgramShaderOpenGLProcessor;
        return $this;
    }
    public function init_1($gl) {
        $this->programHandle = $this->shaderInitializer->init_3($gl, $this->shaderArray, \org\allbinary\logic\string\StringUtil::getInstance_0()->getArrayInstance_0());
    }
}

\org\allbinary\graphics\opengles\shader\ShaderComposite::jclinit();

