<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\opengles;

class OpenGLCapabilities extends \java\lang\Object_ {
    public $CUSTOM_GL_SURFACE_VIEW = false;
    public $VERSION_1_0 = null;
    public $VERSION_1_1 = null;
    public $VERSION_2_0 = null;
    public $VERSION_3_0 = null;
    public $VERSION_3_1 = null;
    public $VERSION_3_2 = null;
    public $VERSION_HIGHER_THAN_EXISTS = null;
    public $glVersion = null;
    public $shaderVersion = 0;
    public $glInstanceVersion = null;
    public $maxTextureSize = 0;
    public static $jci_OpenGLCapabilities = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_OpenGLCapabilities) {
            return;
        }
        self::$jci_OpenGLCapabilities = true;
        self::$instance = (new \org\allbinary\graphics\opengles\OpenGLCapabilities())->jinit_OpenGLCapabilities_0();
    }

    public function initFields_OpenGLCapabilities() {
        $this->CUSTOM_GL_SURFACE_VIEW = true;
        $this->VERSION_1_0 = '1.0';
        $this->VERSION_1_1 = '1.1';
        $this->VERSION_2_0 = '2.0';
        $this->VERSION_3_0 = '3.0';
        $this->VERSION_3_1 = '3.1';
        $this->VERSION_3_2 = '3.2';
        $this->VERSION_HIGHER_THAN_EXISTS = '999.999';
        $this->glVersion = \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
        $this->shaderVersion = 0;
        $this->glInstanceVersion = \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
        $this->maxTextureSize = 64;
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_OpenGLCapabilities_0() {
        $this->jinit_Object_0();
        $this->initFields_OpenGLCapabilities();
        return $this;
    }
    public function isInitialized_0() {
        return true;
    }
    public function initCapabilities_1($gl) {
    }
    public function isGlExtensionDrawTexture_0() {
        return false;
    }
    public function getGlVersion_0() {
        return $this->glVersion;
    }
    public function isVertexBufferObjectSupport_0() {
        return false;
    }
    public function isTextureSizeValid_1($widthAndHeight) {
        return true;
    }
}

\org\allbinary\graphics\opengles\OpenGLCapabilities::jclinit();

