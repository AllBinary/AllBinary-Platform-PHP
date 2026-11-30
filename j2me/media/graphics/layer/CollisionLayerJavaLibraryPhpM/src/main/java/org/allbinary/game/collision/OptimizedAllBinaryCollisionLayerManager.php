<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\collision;

class OptimizedAllBinaryCollisionLayerManager extends \org\allbinary\layer\LayerManager {
    public static $jci_OptimizedAllBinaryCollisionLayerManager = false;

    public static function jclinit() {
        if (self::$jci_OptimizedAllBinaryCollisionLayerManager) {
            return;
        }
        self::$jci_OptimizedAllBinaryCollisionLayerManager = true;
    }

    public function initFields_OptimizedAllBinaryCollisionLayerManager() {
        return $this;
    }
    public function jinit_OptimizedAllBinaryCollisionLayerManager_0() {
        $this->jinit_LayerManager_1(\org\allbinary\layer\LayerManagerNoDebug::getInstance_0());
        $this->initFields_OptimizedAllBinaryCollisionLayerManager();
        return $this;
    }
}

\org\allbinary\game\collision\OptimizedAllBinaryCollisionLayerManager::jclinit();

