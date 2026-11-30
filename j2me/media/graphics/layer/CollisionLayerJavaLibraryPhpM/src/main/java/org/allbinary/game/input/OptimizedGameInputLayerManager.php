<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input;

class OptimizedGameInputLayerManager extends \org\allbinary\layer\LayerManager {
    public static $jci_OptimizedGameInputLayerManager = false;

    public static function jclinit() {
        if (self::$jci_OptimizedGameInputLayerManager) {
            return;
        }
        self::$jci_OptimizedGameInputLayerManager = true;
    }

    public function initFields_OptimizedGameInputLayerManager() {
        return $this;
    }
    public function jinit_OptimizedGameInputLayerManager_0() {
        $this->jinit_LayerManager_1(\org\allbinary\layer\LayerManagerNoDebug::getInstance_0());
        $this->initFields_OptimizedGameInputLayerManager();
        return $this;
    }
}

\org\allbinary\game\input\OptimizedGameInputLayerManager::jclinit();

