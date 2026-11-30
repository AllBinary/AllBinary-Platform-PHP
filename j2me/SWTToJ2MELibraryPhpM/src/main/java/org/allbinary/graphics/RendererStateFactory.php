<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics;

class RendererStateFactory extends \java\lang\Object_ {
    public $loaded = false;
    public $surfaceChanged = false;
    public static $jci_RendererStateFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_RendererStateFactory) {
            return;
        }
        self::$jci_RendererStateFactory = true;
        self::$instance = (new \org\allbinary\graphics\RendererStateFactory())->jinit_RendererStateFactory_0();
    }

    public function initFields_RendererStateFactory() {
        $this->loaded = false;
        $this->surfaceChanged = false;
        return $this;
    }

    public function jinit_RendererStateFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_RendererStateFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function setLoaded_1($loaded) {
        $this->loaded = $loaded;
    }
    public function isLoaded_0() {
        return $this->loaded;
    }
    public function setSurfaceChanged_1($initialized) {
        $this->surfaceChanged = $initialized;
    }
    public function isSurfaceChanged_0() {
        return $this->surfaceChanged;
    }
}

\org\allbinary\graphics\RendererStateFactory::jclinit();

