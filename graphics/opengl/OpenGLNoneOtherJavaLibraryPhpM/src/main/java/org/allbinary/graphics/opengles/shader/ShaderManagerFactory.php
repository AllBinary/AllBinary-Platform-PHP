<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\opengles\shader;

class ShaderManagerFactory extends \java\lang\Object_ {
    public static $jci_ShaderManagerFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ShaderManagerFactory) {
            return;
        }
        self::$jci_ShaderManagerFactory = true;
        self::$instance = (new \org\allbinary\graphics\opengles\shader\ShaderManagerFactory())->jinit_ShaderManagerFactory_0();
    }

    public function initFields_ShaderManagerFactory() {
        return $this;
    }

    public function jinit_ShaderManagerFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_ShaderManagerFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function create_0() {
        return \org\allbinary\graphics\opengles\shader\ShaderManager::getInstance_0();
    }
}

\org\allbinary\graphics\opengles\shader\ShaderManagerFactory::jclinit();

