<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\opengles;

class OpenGLVersionValidator extends \java\lang\Object_ {
    public $EGL_CONTEXT_CLIENT_VERSION_VALUE = 0;
    public static $jci_OpenGLVersionValidator = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_OpenGLVersionValidator) {
            return;
        }
        self::$jci_OpenGLVersionValidator = true;
        self::$instance = (new \org\allbinary\graphics\opengles\OpenGLVersionValidator())->jinit_OpenGLVersionValidator_0();
    }

    public function initFields_OpenGLVersionValidator() {
        $this->EGL_CONTEXT_CLIENT_VERSION_VALUE = -1;
        return $this;
    }

    public function jinit_OpenGLVersionValidator_0() {
        $this->jinit_Object_0();
        $this->initFields_OpenGLVersionValidator();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function isGL31OrHigher_0() {
        return false;
    }
    public function isAvailable_1($glVersionRequired) {
        return false;
    }
    public function setShaderComposite_2($shaderComposite, $anyType) {
    }
}

\org\allbinary\graphics\opengles\OpenGLVersionValidator::jclinit();

