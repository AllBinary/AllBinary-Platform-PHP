<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\special;

class SpecialDownGameInputInterfaceProcessor extends \org\allbinary\game\layer\special\SpecialGameInputInterfaceProcessor {
    public static $jci_SpecialDownGameInputInterfaceProcessor = false;

    public static function jclinit() {
        if (self::$jci_SpecialDownGameInputInterfaceProcessor) {
            return;
        }
        self::$jci_SpecialDownGameInputInterfaceProcessor = true;
    }

    public function initFields_SpecialDownGameInputInterfaceProcessor() {
        return $this;
    }
    public function jinit_SpecialDownGameInputInterfaceProcessor_1($collidableDestroyableDamageableLayer) {
        $this->jinit_SpecialGameInputInterfaceProcessor_1($collidableDestroyableDamageableLayer);
        $this->initFields_SpecialDownGameInputInterfaceProcessor();
        return $this;
    }
    public function processEvent_2($allbinaryLayerManager, $gameKeyEvent) {
        $this->specialGameInputInterface->down_0();
    }
}

\org\allbinary\game\layer\special\SpecialDownGameInputInterfaceProcessor::jclinit();

