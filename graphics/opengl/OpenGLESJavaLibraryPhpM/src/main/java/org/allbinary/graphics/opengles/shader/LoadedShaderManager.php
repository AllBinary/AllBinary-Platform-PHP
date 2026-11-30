<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\opengles\shader;

class LoadedShaderManager extends \java\lang\Object_ {
    public static $jci_LoadedShaderManager = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_LoadedShaderManager) {
            return;
        }
        self::$jci_LoadedShaderManager = true;
        self::$instance = (new \org\allbinary\graphics\opengles\shader\ShaderManager())->jinit_ShaderManager_2(-1, -1);
    }

    public function initFields_LoadedShaderManager() {
        return $this;
    }

    public function jinit_LoadedShaderManager_0() {
        $this->jinit_Object_0();
        $this->initFields_LoadedShaderManager();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\graphics\opengles\shader\LoadedShaderManager::jclinit();

