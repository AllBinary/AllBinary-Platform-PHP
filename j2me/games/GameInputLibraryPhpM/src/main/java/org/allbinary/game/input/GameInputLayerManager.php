<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input;

class GameInputLayerManager extends \org\allbinary\layer\LayerManager {
    public static $jci_GameInputLayerManager = false;

    public static function jclinit() {
        if (self::$jci_GameInputLayerManager) {
            return;
        }
        self::$jci_GameInputLayerManager = true;
    }

    public function initFields_GameInputLayerManager() {
        return $this;
    }
    public function jinit_GameInputLayerManager_0() {
        $this->jinit_LayerManager_1(\org\allbinary\layer\LayerManagerNoDebug::getInstance_0());
        $this->initFields_GameInputLayerManager();
        return $this;
    }
}

\org\allbinary\game\input\GameInputLayerManager::jclinit();

