<?php
// Generated Code Do Not Modify
namespace org\allbinary\ai;

class ArtificialIntelligenceLayerManager extends \org\allbinary\layer\LayerManager {
    public static $jci_ArtificialIntelligenceLayerManager = false;

    public static function jclinit() {
        if (self::$jci_ArtificialIntelligenceLayerManager) {
            return;
        }
        self::$jci_ArtificialIntelligenceLayerManager = true;
    }

    public function initFields_ArtificialIntelligenceLayerManager() {
        return $this;
    }
    public function jinit_ArtificialIntelligenceLayerManager_0() {
        $this->jinit_LayerManager_1(\org\allbinary\layer\LayerManagerNoDebug::getInstance_0());
        $this->initFields_ArtificialIntelligenceLayerManager();
        return $this;
    }
}

\org\allbinary\ai\ArtificialIntelligenceLayerManager::jclinit();

