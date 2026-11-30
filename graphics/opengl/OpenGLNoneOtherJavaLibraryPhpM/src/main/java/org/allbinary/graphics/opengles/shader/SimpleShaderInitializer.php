<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\opengles\shader;

class SimpleShaderInitializer extends \org\allbinary\graphics\opengles\shader\ShaderInitializer {
    public static $jci_SimpleShaderInitializer = false;
    public static $instanceC = null;

    public static function jclinit() {
        if (self::$jci_SimpleShaderInitializer) {
            return;
        }
        self::$jci_SimpleShaderInitializer = true;
        self::$instanceC = (new \org\allbinary\graphics\opengles\shader\SimpleShaderInitializer())->jinit_SimpleShaderInitializer_0();
    }

    public function initFields_SimpleShaderInitializer() {
        return $this;
    }

    public function jinit_SimpleShaderInitializer_0() {
        $this->jinit_ShaderInitializer_0();
        $this->initFields_SimpleShaderInitializer();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instanceC;
    }
}

\org\allbinary\graphics\opengles\shader\SimpleShaderInitializer::jclinit();

