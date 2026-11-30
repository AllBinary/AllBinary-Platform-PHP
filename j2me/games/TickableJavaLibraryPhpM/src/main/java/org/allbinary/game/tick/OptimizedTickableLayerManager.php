<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\tick;

class OptimizedTickableLayerManager extends \org\allbinary\layer\LayerManager {
    public static $jci_OptimizedTickableLayerManager = false;

    public static function jclinit() {
        if (self::$jci_OptimizedTickableLayerManager) {
            return;
        }
        self::$jci_OptimizedTickableLayerManager = true;
    }

    public function initFields_OptimizedTickableLayerManager() {
        return $this;
    }
    public function jinit_OptimizedTickableLayerManager_0() {
        $this->jinit_LayerManager_1(\org\allbinary\layer\LayerManagerNoDebug::getInstance_0());
        $this->initFields_OptimizedTickableLayerManager();
        return $this;
    }
}

\org\allbinary\game\tick\OptimizedTickableLayerManager::jclinit();

