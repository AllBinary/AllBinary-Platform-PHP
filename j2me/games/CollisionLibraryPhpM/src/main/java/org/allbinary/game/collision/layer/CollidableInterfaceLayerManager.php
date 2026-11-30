<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\collision\layer;

class CollidableInterfaceLayerManager extends \org\allbinary\layer\LayerManager {
    public static $jci_CollidableInterfaceLayerManager = false;

    public static function jclinit() {
        if (self::$jci_CollidableInterfaceLayerManager) {
            return;
        }
        self::$jci_CollidableInterfaceLayerManager = true;
    }

    public function initFields_CollidableInterfaceLayerManager() {
        return $this;
    }
    public function jinit_CollidableInterfaceLayerManager_0() {
        $this->jinit_LayerManager_1(\org\allbinary\layer\LayerManagerNoDebug::getInstance_0());
        $this->initFields_CollidableInterfaceLayerManager();
        return $this;
    }
}

\org\allbinary\game\collision\layer\CollidableInterfaceLayerManager::jclinit();

