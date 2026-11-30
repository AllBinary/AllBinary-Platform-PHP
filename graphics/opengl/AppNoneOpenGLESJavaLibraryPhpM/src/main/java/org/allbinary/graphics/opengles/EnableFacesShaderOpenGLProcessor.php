<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\opengles;

class EnableFacesShaderOpenGLProcessor extends \org\allbinary\graphics\threed\min3d\renderer\processor\ObjectThreedOpenGLProcessor {
    public static $jci_EnableFacesShaderOpenGLProcessor = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_EnableFacesShaderOpenGLProcessor) {
            return;
        }
        self::$jci_EnableFacesShaderOpenGLProcessor = true;
        self::$instance = (new \org\allbinary\graphics\opengles\EnableFacesShaderOpenGLProcessor())->jinit_EnableFacesShaderOpenGLProcessor_0();
    }

    public function initFields_EnableFacesShaderOpenGLProcessor() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_EnableFacesShaderOpenGLProcessor_0() {
        $this->jinit_ObjectThreedOpenGLProcessor_0();
        $this->initFields_EnableFacesShaderOpenGLProcessor();
        return $this;
    }
    public function process_2($gl, $anyType) {
    }
}

\org\allbinary\graphics\opengles\EnableFacesShaderOpenGLProcessor::jclinit();

