<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\special;

class Special5GameInputInterfaceProcessor extends \org\allbinary\game\layer\special\SpecialGameInputInterfaceProcessor {
    public static $jci_Special5GameInputInterfaceProcessor = false;

    public static function jclinit() {
        if (self::$jci_Special5GameInputInterfaceProcessor) {
            return;
        }
        self::$jci_Special5GameInputInterfaceProcessor = true;
    }

    public function initFields_Special5GameInputInterfaceProcessor() {
        return $this;
    }
    public function jinit_Special5GameInputInterfaceProcessor_1($collidableDestroyableDamageableLayer) {
        $this->jinit_SpecialGameInputInterfaceProcessor_1($collidableDestroyableDamageableLayer);
        $this->initFields_Special5GameInputInterfaceProcessor();
        return $this;
    }
    public function processEvent_2($allbinaryLayerManager, $gameKeyEvent) {
        $this->specialGameInputInterface->special5_2($allbinaryLayerManager, $gameKeyEvent);
    }
}

\org\allbinary\game\layer\special\Special5GameInputInterfaceProcessor::jclinit();

