<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\tick;

class TickableLayerManager extends \org\allbinary\layer\LayerManager {
    public static $jci_TickableLayerManager = false;

    public static function jclinit() {
        if (self::$jci_TickableLayerManager) {
            return;
        }
        self::$jci_TickableLayerManager = true;
    }

    public function initFields_TickableLayerManager() {
        return $this;
    }
    public function jinit_TickableLayerManager_0() {
        $this->jinit_LayerManager_1(\org\allbinary\layer\LayerManagerNoDebug::getInstance_0());
        $this->initFields_TickableLayerManager();
        return $this;
    }
}

\org\allbinary\game\tick\TickableLayerManager::jclinit();

