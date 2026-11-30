<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\opengles;

class ColorAttributePointerOpenGLProcessor extends \org\allbinary\graphics\threed\min3d\renderer\processor\ObjectThreedOpenGLProcessor {
    public static $jci_ColorAttributePointerOpenGLProcessor = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ColorAttributePointerOpenGLProcessor) {
            return;
        }
        self::$jci_ColorAttributePointerOpenGLProcessor = true;
        self::$instance = (new \org\allbinary\graphics\opengles\ColorAttributePointerOpenGLProcessor())->jinit_ColorAttributePointerOpenGLProcessor_0();
    }

    public function initFields_ColorAttributePointerOpenGLProcessor() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_ColorAttributePointerOpenGLProcessor_0() {
        $this->jinit_ObjectThreedOpenGLProcessor_0();
        $this->initFields_ColorAttributePointerOpenGLProcessor();
        return $this;
    }
    public function process_2($gl, $anyType) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
}

\org\allbinary\graphics\opengles\ColorAttributePointerOpenGLProcessor::jclinit();

