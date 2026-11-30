<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\opengles\shader;

class AppRendererShaderUpdaterFactory extends \org\allbinary\graphics\opengles\shader\ShaderUpdater {
    public $NULL_SHADER_COMPOSITE_ARRAY = null;
    public $shaderCompositeArray = null;
    public $shaderOpenGLProcessorArray = null;
    public static $jci_AppRendererShaderUpdaterFactory = false;
    public static $instanceC = null;

    public static function jclinit() {
        if (self::$jci_AppRendererShaderUpdaterFactory) {
            return;
        }
        self::$jci_AppRendererShaderUpdaterFactory = true;
        self::$instanceC = (new \org\allbinary\graphics\opengles\shader\AppRendererShaderUpdaterFactory())->jinit_AppRendererShaderUpdaterFactory_0();
    }

    public function initFields_AppRendererShaderUpdaterFactory() {
        $this->NULL_SHADER_COMPOSITE_ARRAY = \JR::newArray(0, null);
        $this->shaderCompositeArray = $this->NULL_SHADER_COMPOSITE_ARRAY;
        $this->shaderOpenGLProcessorArray = \JR::newArray(0, null);
        return $this;
    }

    public function jinit_AppRendererShaderUpdaterFactory_0() {
        $this->jinit_ShaderUpdater_0();
        $this->initFields_AppRendererShaderUpdaterFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instanceC;
    }
    public function getTestShaders_0() {
        return $this->shaderOpenGLProcessorArray;
    }
    public function setShaderComposite_1($object3d) {
    }
}

\org\allbinary\graphics\opengles\shader\AppRendererShaderUpdaterFactory::jclinit();

