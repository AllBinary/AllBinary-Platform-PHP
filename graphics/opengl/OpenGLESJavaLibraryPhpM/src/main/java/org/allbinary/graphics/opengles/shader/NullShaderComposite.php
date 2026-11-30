<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\opengles\shader;

class NullShaderComposite extends \org\allbinary\graphics\opengles\shader\ShaderComposite {
    public static $jci_NullShaderComposite = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_NullShaderComposite) {
            return;
        }
        self::$jci_NullShaderComposite = true;
        self::$instance = (new \org\allbinary\graphics\opengles\shader\NullShaderComposite_NullShaderComposite_Anon_instance_1())->jinit_NullShaderComposite_NullShaderComposite_Anon_instance_1_8(\org\allbinary\graphics\opengles\OpenGLCapabilities::getInstance_0()->VERSION_2_0, \JR::arr([(new \org\allbinary\graphics\opengles\shader\Shader())->jinit_Shader_0(), (new \org\allbinary\graphics\opengles\shader\Shader())->jinit_Shader_0()]), \org\allbinary\graphics\opengles\shader\CompositeShaderUpdater::getInstance_0(), \org\allbinary\graphics\opengles\shader\ShaderInitializer::getInstance_0(), \org\allbinary\graphics\opengles\shader\ModelViewProjection::getInstance_0(), \org\allbinary\graphics\opengles\NullOpenGLProcessorFactory::getInstance_0(), \org\allbinary\graphics\opengles\NullOpenGLProcessorFactory::getInstance_0(), \org\allbinary\graphics\opengles\NullOpenGLProcessorFactory::getInstance_0());
    }

    public function initFields_NullShaderComposite() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_NullShaderComposite_8($requiresOpenGLVersion, $shaderArray, $compositeShaderUpdater, $shaderInitializer, $modelViewProjection, $colorOpenGLProcessor, $vertexOpenGLProcessor, $disableProgramShaderOpenGLProcessor) {
        $this->jinit_ShaderComposite_8($requiresOpenGLVersion, $shaderArray, $compositeShaderUpdater, $shaderInitializer, $modelViewProjection, $colorOpenGLProcessor, $vertexOpenGLProcessor, $disableProgramShaderOpenGLProcessor);
        $this->initFields_NullShaderComposite();
        $this->useProgramShaderOpenGLProcessor = \org\allbinary\graphics\opengles\NullOpenGLProcessorFactory::getInstance_0();
        return $this;
    }
}

class NullShaderComposite_NullShaderComposite_Anon_instance_1 extends \org\allbinary\graphics\opengles\shader\NullShaderComposite {
    public static $jci_NullShaderComposite_NullShaderComposite_Anon_instance_1 = false;

    public static function jclinit() {
        if (self::$jci_NullShaderComposite_NullShaderComposite_Anon_instance_1) {
            return;
        }
        self::$jci_NullShaderComposite_NullShaderComposite_Anon_instance_1 = true;
    }

    public function initFields_NullShaderComposite_NullShaderComposite_Anon_instance_1() {
        return $this;
    }
        public function jinit_NullShaderComposite_NullShaderComposite_Anon_instance_1_8($jarg0, $jarg1, $jarg2, $jarg3, $jarg4, $jarg5, $jarg6, $jarg7) {
            $this->jinit_NullShaderComposite_8($jarg0, $jarg1, $jarg2, $jarg3, $jarg4, $jarg5, $jarg6, $jarg7);
            $this->initFields_NullShaderComposite_NullShaderComposite_Anon_instance_1();
            return $this;
        }
        public function init_1($gl) {
        }
}

\org\allbinary\graphics\opengles\shader\NullShaderComposite::jclinit();
\org\allbinary\graphics\opengles\shader\NullShaderComposite_NullShaderComposite_Anon_instance_1::jclinit();

