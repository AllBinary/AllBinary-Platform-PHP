<?php
// Generated Code Do Not Modify
namespace org\allbinary\layer;

class LayerManagerNoDebug extends \org\allbinary\layer\LayerManagerLoggingBase {
    public static $jci_LayerManagerNoDebug = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_LayerManagerNoDebug) {
            return;
        }
        self::$jci_LayerManagerNoDebug = true;
        self::$instance = (new \org\allbinary\layer\LayerManagerNoDebug())->jinit_LayerManagerNoDebug_0();
    }

    public function initFields_LayerManagerNoDebug() {
        return $this;
    }

    public function jinit_LayerManagerNoDebug_0() {
        $this->jinit_LayerManagerLoggingBase_0();
        $this->initFields_LayerManagerNoDebug();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\layer\LayerManagerNoDebug::jclinit();

