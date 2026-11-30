<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\special;

class SpecialStrafeRightGameInputInterfaceProcessor extends \org\allbinary\game\layer\special\SpecialGameInputInterfaceProcessor {
    public static $jci_SpecialStrafeRightGameInputInterfaceProcessor = false;

    public static function jclinit() {
        if (self::$jci_SpecialStrafeRightGameInputInterfaceProcessor) {
            return;
        }
        self::$jci_SpecialStrafeRightGameInputInterfaceProcessor = true;
    }

    public function initFields_SpecialStrafeRightGameInputInterfaceProcessor() {
        return $this;
    }
    public function jinit_SpecialStrafeRightGameInputInterfaceProcessor_1($collidableDestroyableDamageableLayer) {
        $this->jinit_SpecialGameInputInterfaceProcessor_1($collidableDestroyableDamageableLayer);
        $this->initFields_SpecialStrafeRightGameInputInterfaceProcessor();
        return $this;
    }
    public function processEvent_2($allbinaryLayerManager, $gameKeyEvent) {
        $this->specialGameInputInterface->strafeRight_0();
    }
}

\org\allbinary\game\layer\special\SpecialStrafeRightGameInputInterfaceProcessor::jclinit();

