<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\special;

class SpecialLeftGameInputInterfaceProcessor extends \org\allbinary\game\layer\special\SpecialGameInputInterfaceProcessor {
    public static $jci_SpecialLeftGameInputInterfaceProcessor = false;

    public static function jclinit() {
        if (self::$jci_SpecialLeftGameInputInterfaceProcessor) {
            return;
        }
        self::$jci_SpecialLeftGameInputInterfaceProcessor = true;
    }

    public function initFields_SpecialLeftGameInputInterfaceProcessor() {
        return $this;
    }
    public function jinit_SpecialLeftGameInputInterfaceProcessor_1($collidableDestroyableDamageableLayer) {
        $this->jinit_SpecialGameInputInterfaceProcessor_1($collidableDestroyableDamageableLayer);
        $this->initFields_SpecialLeftGameInputInterfaceProcessor();
        return $this;
    }
    public function processEvent_2($allbinaryLayerManager, $gameKeyEvent) {
        $this->specialGameInputInterface->left_0();
    }
}

\org\allbinary\game\layer\special\SpecialLeftGameInputInterfaceProcessor::jclinit();

