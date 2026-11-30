<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\opengles\shader;

class OpenGLObject3dProcessor extends \java\lang\Object_ {
    public $commonStrings = null;
    public static $jci_OpenGLObject3dProcessor = false;

    public static function jclinit() {
        if (self::$jci_OpenGLObject3dProcessor) {
            return;
        }
        self::$jci_OpenGLObject3dProcessor = true;
    }

    public function initFields_OpenGLObject3dProcessor() {
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }

    public function jinit_OpenGLObject3dProcessor_0() {
        $this->jinit_Object_0();
        $this->initFields_OpenGLObject3dProcessor();
        return $this;
    }
    public function process_2($gl, $object3d) {
    }
    public function process_3($gl, $object3d, $index) {
    }
}

\org\allbinary\graphics\opengles\shader\OpenGLObject3dProcessor::jclinit();

