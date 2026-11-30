<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\special;

class SpecialUpGameInputInterfaceProcessor extends \org\allbinary\game\layer\special\SpecialGameInputInterfaceProcessor {
    public static $jci_SpecialUpGameInputInterfaceProcessor = false;

    public static function jclinit() {
        if (self::$jci_SpecialUpGameInputInterfaceProcessor) {
            return;
        }
        self::$jci_SpecialUpGameInputInterfaceProcessor = true;
    }

    public function initFields_SpecialUpGameInputInterfaceProcessor() {
        return $this;
    }
    public function jinit_SpecialUpGameInputInterfaceProcessor_1($collidableDestroyableDamageableLayer) {
        $this->jinit_SpecialGameInputInterfaceProcessor_1($collidableDestroyableDamageableLayer);
        $this->initFields_SpecialUpGameInputInterfaceProcessor();
        return $this;
    }
    public function processEvent_2($allbinaryLayerManager, $gameKeyEvent) {
        $this->specialGameInputInterface->up_0();
    }
}

\org\allbinary\game\layer\special\SpecialUpGameInputInterfaceProcessor::jclinit();

