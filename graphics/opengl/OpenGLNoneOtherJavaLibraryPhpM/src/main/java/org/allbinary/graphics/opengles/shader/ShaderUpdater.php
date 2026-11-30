<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\opengles\shader;

class ShaderUpdater extends \java\lang\Object_ {
    public $commonStrings = null;
    public $rendererStrings = null;
    public static $jci_ShaderUpdater = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ShaderUpdater) {
            return;
        }
        self::$jci_ShaderUpdater = true;
        self::$instance = (new \org\allbinary\graphics\opengles\shader\ShaderUpdater())->jinit_ShaderUpdater_0();
    }

    public function initFields_ShaderUpdater() {
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->rendererStrings = \org\allbinary\graphics\opengles\renderer\RendererStrings::getInstance_0();
        return $this;
    }

    public function jinit_ShaderUpdater_0() {
        $this->jinit_Object_0();
        $this->initFields_ShaderUpdater();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function onSurfaceCreated_2($gl, $eglConfig) {
    }
}

\org\allbinary\graphics\opengles\shader\ShaderUpdater::jclinit();

