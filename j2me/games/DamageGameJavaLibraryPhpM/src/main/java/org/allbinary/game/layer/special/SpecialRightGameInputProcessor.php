<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\special;

class SpecialRightGameInputProcessor extends \org\allbinary\game\layer\special\SpecialGameInputProcessor {
    public static $jci_SpecialRightGameInputProcessor = false;

    public static function jclinit() {
        if (self::$jci_SpecialRightGameInputProcessor) {
            return;
        }
        self::$jci_SpecialRightGameInputProcessor = true;
    }

    public function initFields_SpecialRightGameInputProcessor() {
        return $this;
    }
    public function jinit_SpecialRightGameInputProcessor_1($collidableDestroyableDamageableLayer) {
        $this->jinit_SpecialGameInputProcessor_1($collidableDestroyableDamageableLayer);
        $this->initFields_SpecialRightGameInputProcessor();
        return $this;
    }
    public function processEvent_2($allbinaryLayerManager, $gameKeyEvent) {
        $this->collidableDestroyableDamageableLayer->right_0();
    }
}

\org\allbinary\game\layer\special\SpecialRightGameInputProcessor::jclinit();

