<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\special;

class SpecialStrafeRightGameInputProcessor extends \org\allbinary\game\layer\special\SpecialGameInputProcessor {
    public static $jci_SpecialStrafeRightGameInputProcessor = false;

    public static function jclinit() {
        if (self::$jci_SpecialStrafeRightGameInputProcessor) {
            return;
        }
        self::$jci_SpecialStrafeRightGameInputProcessor = true;
    }

    public function initFields_SpecialStrafeRightGameInputProcessor() {
        return $this;
    }
    public function jinit_SpecialStrafeRightGameInputProcessor_1($collidableDestroyableDamageableLayer) {
        $this->jinit_SpecialGameInputProcessor_1($collidableDestroyableDamageableLayer);
        $this->initFields_SpecialStrafeRightGameInputProcessor();
        return $this;
    }
    public function processEvent_2($allbinaryLayerManager, $gameKeyEvent) {
        $this->collidableDestroyableDamageableLayer->strafeRight_0();
    }
}

\org\allbinary\game\layer\special\SpecialStrafeRightGameInputProcessor::jclinit();

