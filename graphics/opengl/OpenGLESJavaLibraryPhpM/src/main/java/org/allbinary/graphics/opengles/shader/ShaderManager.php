<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\opengles\shader;

class ShaderManager extends \java\lang\Object_ {
    public $commonStrings = null;
    public $LOAD_SHADER = null;
    public $__VERSION__ = null;
    public $GL_VERTEX_SHADER = 0;
    public $GL_FRAGMENT_SHADER = 0;
    public static $jci_ShaderManager = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ShaderManager) {
            return;
        }
        self::$jci_ShaderManager = true;
        self::$instance = (new \org\allbinary\graphics\opengles\shader\ShaderManager())->jinit_ShaderManager_2(-1, -1);
    }

    public function initFields_ShaderManager() {
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->LOAD_SHADER = 'loadShader';
        $this->__VERSION__ = '__VERSION__';
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_ShaderManager_2($GL_VERTEX_SHADER, $GL_FRAGMENT_SHADER) {
        $this->jinit_Object_0();
        $this->initFields_ShaderManager();
        $this->GL_VERTEX_SHADER = $GL_VERTEX_SHADER;
        $this->GL_FRAGMENT_SHADER = $GL_FRAGMENT_SHADER;
        return $this;
    }
    public function load_4($gl, $resource, $shaderAsStringArray, $shaderType) {
        return -1;
    }
    public function loadShader_4($gl, $resource, $stringList, $shaderType) {
        return -1;
    }
}

\org\allbinary\graphics\opengles\shader\ShaderManager::jclinit();

