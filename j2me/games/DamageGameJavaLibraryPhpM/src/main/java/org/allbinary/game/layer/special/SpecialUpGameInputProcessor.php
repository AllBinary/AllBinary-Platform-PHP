<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\special;

class SpecialUpGameInputProcessor extends \org\allbinary\game\layer\special\SpecialGameInputProcessor {
    public static $jci_SpecialUpGameInputProcessor = false;

    public static function jclinit() {
        if (self::$jci_SpecialUpGameInputProcessor) {
            return;
        }
        self::$jci_SpecialUpGameInputProcessor = true;
    }

    public function initFields_SpecialUpGameInputProcessor() {
        return $this;
    }
    public function jinit_SpecialUpGameInputProcessor_1($collidableDestroyableDamageableLayer) {
        $this->jinit_SpecialGameInputProcessor_1($collidableDestroyableDamageableLayer);
        $this->initFields_SpecialUpGameInputProcessor();
        return $this;
    }
    public function processEvent_2($allbinaryLayerManager, $gameKeyEvent) {
        $this->collidableDestroyableDamageableLayer->up_0();
    }
}

\org\allbinary\game\layer\special\SpecialUpGameInputProcessor::jclinit();

