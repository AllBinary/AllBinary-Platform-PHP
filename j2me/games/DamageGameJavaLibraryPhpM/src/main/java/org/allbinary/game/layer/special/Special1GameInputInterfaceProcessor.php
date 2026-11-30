<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\special;

class Special1GameInputInterfaceProcessor extends \org\allbinary\game\layer\special\SpecialGameInputInterfaceProcessor {
    public static $jci_Special1GameInputInterfaceProcessor = false;

    public static function jclinit() {
        if (self::$jci_Special1GameInputInterfaceProcessor) {
            return;
        }
        self::$jci_Special1GameInputInterfaceProcessor = true;
    }

    public function initFields_Special1GameInputInterfaceProcessor() {
        return $this;
    }
    public function jinit_Special1GameInputInterfaceProcessor_1($collidableDestroyableDamageableLayer) {
        $this->jinit_SpecialGameInputInterfaceProcessor_1($collidableDestroyableDamageableLayer);
        $this->initFields_Special1GameInputInterfaceProcessor();
        return $this;
    }
    public function processEvent_2($allbinaryLayerManager, $gameKeyEvent) {
        $this->specialGameInputInterface->special1_2($allbinaryLayerManager, $gameKeyEvent);
    }
}

\org\allbinary\game\layer\special\Special1GameInputInterfaceProcessor::jclinit();

