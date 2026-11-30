<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\special;

class SpecialFireGameInputInterfaceProcessor extends \org\allbinary\game\layer\special\SpecialGameInputInterfaceProcessor {
    public static $jci_SpecialFireGameInputInterfaceProcessor = false;

    public static function jclinit() {
        if (self::$jci_SpecialFireGameInputInterfaceProcessor) {
            return;
        }
        self::$jci_SpecialFireGameInputInterfaceProcessor = true;
    }

    public function initFields_SpecialFireGameInputInterfaceProcessor() {
        return $this;
    }
    public function jinit_SpecialFireGameInputInterfaceProcessor_1($collidableDestroyableDamageableLayer) {
        $this->jinit_SpecialGameInputInterfaceProcessor_1($collidableDestroyableDamageableLayer);
        $this->initFields_SpecialFireGameInputInterfaceProcessor();
        return $this;
    }
    public function processEvent_2($allbinaryLayerManager, $gameKeyEvent) {
        $this->specialGameInputInterface->fire_2($allbinaryLayerManager, $gameKeyEvent);
    }
}

\org\allbinary\game\layer\special\SpecialFireGameInputInterfaceProcessor::jclinit();

