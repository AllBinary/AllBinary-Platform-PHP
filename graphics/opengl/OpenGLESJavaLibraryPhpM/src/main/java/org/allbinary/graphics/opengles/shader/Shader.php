<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\opengles\shader;

class Shader extends \java\lang\Object_ {
    public $shaderName = null;
    public $shaderStringList = null;
    public $shaderAsString = null;
    public $shaderHandle = 0;
    public static $jci_Shader = false;

    public static function jclinit() {
        if (self::$jci_Shader) {
            return;
        }
        self::$jci_Shader = true;
    }

    public function initFields_Shader() {
        $this->shaderName = \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
        $this->shaderStringList = \org\allbinary\util\BasicArrayListUtil::getInstance_0()->getImmutableInstance_0();
        $this->shaderAsString = \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
        return $this;
    }

    public function jinit_Shader_0() {
        $this->jinit_Object_0();
        $this->initFields_Shader();
        return $this;
    }
}

\org\allbinary\graphics\opengles\shader\Shader::jclinit();

