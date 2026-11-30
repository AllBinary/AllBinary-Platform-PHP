<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\special;

class SpecialRightGameInputInterfaceProcessor extends \org\allbinary\game\layer\special\SpecialGameInputInterfaceProcessor {
    public static $jci_SpecialRightGameInputInterfaceProcessor = false;

    public static function jclinit() {
        if (self::$jci_SpecialRightGameInputInterfaceProcessor) {
            return;
        }
        self::$jci_SpecialRightGameInputInterfaceProcessor = true;
    }

    public function initFields_SpecialRightGameInputInterfaceProcessor() {
        return $this;
    }
    public function jinit_SpecialRightGameInputInterfaceProcessor_1($collidableDestroyableDamageableLayer) {
        $this->jinit_SpecialGameInputInterfaceProcessor_1($collidableDestroyableDamageableLayer);
        $this->initFields_SpecialRightGameInputInterfaceProcessor();
        return $this;
    }
    public function processEvent_2($allbinaryLayerManager, $gameKeyEvent) {
        $this->specialGameInputInterface->right_0();
    }
}

\org\allbinary\game\layer\special\SpecialRightGameInputInterfaceProcessor::jclinit();

