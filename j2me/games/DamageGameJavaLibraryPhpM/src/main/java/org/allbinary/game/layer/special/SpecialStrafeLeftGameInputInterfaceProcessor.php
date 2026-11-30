<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\special;

class SpecialStrafeLeftGameInputInterfaceProcessor extends \org\allbinary\game\layer\special\SpecialGameInputInterfaceProcessor {
    public static $jci_SpecialStrafeLeftGameInputInterfaceProcessor = false;

    public static function jclinit() {
        if (self::$jci_SpecialStrafeLeftGameInputInterfaceProcessor) {
            return;
        }
        self::$jci_SpecialStrafeLeftGameInputInterfaceProcessor = true;
    }

    public function initFields_SpecialStrafeLeftGameInputInterfaceProcessor() {
        return $this;
    }
    public function jinit_SpecialStrafeLeftGameInputInterfaceProcessor_1($collidableDestroyableDamageableLayer) {
        $this->jinit_SpecialGameInputInterfaceProcessor_1($collidableDestroyableDamageableLayer);
        $this->initFields_SpecialStrafeLeftGameInputInterfaceProcessor();
        return $this;
    }
    public function processEvent_2($allbinaryLayerManager, $gameKeyEvent) {
        $this->specialGameInputInterface->strafeLeft_0();
    }
}

\org\allbinary\game\layer\special\SpecialStrafeLeftGameInputInterfaceProcessor::jclinit();

