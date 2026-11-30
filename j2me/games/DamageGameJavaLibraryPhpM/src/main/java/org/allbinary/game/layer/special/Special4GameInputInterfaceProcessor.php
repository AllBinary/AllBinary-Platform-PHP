<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\special;

class Special4GameInputInterfaceProcessor extends \org\allbinary\game\layer\special\SpecialGameInputInterfaceProcessor {
    public static $jci_Special4GameInputInterfaceProcessor = false;

    public static function jclinit() {
        if (self::$jci_Special4GameInputInterfaceProcessor) {
            return;
        }
        self::$jci_Special4GameInputInterfaceProcessor = true;
    }

    public function initFields_Special4GameInputInterfaceProcessor() {
        return $this;
    }
    public function jinit_Special4GameInputInterfaceProcessor_1($collidableDestroyableDamageableLayer) {
        $this->jinit_SpecialGameInputInterfaceProcessor_1($collidableDestroyableDamageableLayer);
        $this->initFields_Special4GameInputInterfaceProcessor();
        return $this;
    }
    public function processEvent_2($allbinaryLayerManager, $gameKeyEvent) {
        $this->specialGameInputInterface->special4_2($allbinaryLayerManager, $gameKeyEvent);
    }
}

\org\allbinary\game\layer\special\Special4GameInputInterfaceProcessor::jclinit();

