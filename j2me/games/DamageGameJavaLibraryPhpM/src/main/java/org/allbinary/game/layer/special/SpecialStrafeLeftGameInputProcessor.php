<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\special;

class SpecialStrafeLeftGameInputProcessor extends \org\allbinary\game\layer\special\SpecialGameInputProcessor {
    public static $jci_SpecialStrafeLeftGameInputProcessor = false;

    public static function jclinit() {
        if (self::$jci_SpecialStrafeLeftGameInputProcessor) {
            return;
        }
        self::$jci_SpecialStrafeLeftGameInputProcessor = true;
    }

    public function initFields_SpecialStrafeLeftGameInputProcessor() {
        return $this;
    }
    public function jinit_SpecialStrafeLeftGameInputProcessor_1($collidableDestroyableDamageableLayer) {
        $this->jinit_SpecialGameInputProcessor_1($collidableDestroyableDamageableLayer);
        $this->initFields_SpecialStrafeLeftGameInputProcessor();
        return $this;
    }
    public function processEvent_2($allbinaryLayerManager, $gameKeyEvent) {
        $this->collidableDestroyableDamageableLayer->strafeLeft_0();
    }
}

\org\allbinary\game\layer\special\SpecialStrafeLeftGameInputProcessor::jclinit();

