<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\opengles\shader;

class ShaderInitializer extends \java\lang\Object_ {
    public $commonStrings = null;
    public static $jci_ShaderInitializer = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ShaderInitializer) {
            return;
        }
        self::$jci_ShaderInitializer = true;
        self::$instance = (new \org\allbinary\graphics\opengles\shader\ShaderInitializer())->jinit_ShaderInitializer_0();
    }

    public function initFields_ShaderInitializer() {
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }

    public function jinit_ShaderInitializer_0() {
        $this->jinit_Object_0();
        $this->initFields_ShaderInitializer();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function init_3($gl, $shader, $attributeArray) {
        return -1;
    }
}

\org\allbinary\graphics\opengles\shader\ShaderInitializer::jclinit();

