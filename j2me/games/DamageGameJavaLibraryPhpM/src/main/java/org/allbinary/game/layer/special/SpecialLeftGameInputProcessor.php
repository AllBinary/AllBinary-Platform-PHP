<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\special;

class SpecialLeftGameInputProcessor extends \org\allbinary\game\layer\special\SpecialGameInputProcessor {
    public static $jci_SpecialLeftGameInputProcessor = false;

    public static function jclinit() {
        if (self::$jci_SpecialLeftGameInputProcessor) {
            return;
        }
        self::$jci_SpecialLeftGameInputProcessor = true;
    }

    public function initFields_SpecialLeftGameInputProcessor() {
        return $this;
    }
    public function jinit_SpecialLeftGameInputProcessor_1($collidableDestroyableDamageableLayer) {
        $this->jinit_SpecialGameInputProcessor_1($collidableDestroyableDamageableLayer);
        $this->initFields_SpecialLeftGameInputProcessor();
        return $this;
    }
    public function processEvent_2($allbinaryLayerManager, $gameKeyEvent) {
        $this->collidableDestroyableDamageableLayer->left_0();
    }
}

\org\allbinary\game\layer\special\SpecialLeftGameInputProcessor::jclinit();

