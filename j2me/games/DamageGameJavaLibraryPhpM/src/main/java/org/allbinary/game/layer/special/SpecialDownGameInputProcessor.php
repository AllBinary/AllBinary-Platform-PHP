<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\special;

class SpecialDownGameInputProcessor extends \org\allbinary\game\layer\special\SpecialGameInputProcessor {
    public static $jci_SpecialDownGameInputProcessor = false;

    public static function jclinit() {
        if (self::$jci_SpecialDownGameInputProcessor) {
            return;
        }
        self::$jci_SpecialDownGameInputProcessor = true;
    }

    public function initFields_SpecialDownGameInputProcessor() {
        return $this;
    }
    public function jinit_SpecialDownGameInputProcessor_1($collidableDestroyableDamageableLayer) {
        $this->jinit_SpecialGameInputProcessor_1($collidableDestroyableDamageableLayer);
        $this->initFields_SpecialDownGameInputProcessor();
        return $this;
    }
    public function processEvent_2($allbinaryLayerManager, $gameKeyEvent) {
        $this->collidableDestroyableDamageableLayer->down_0();
    }
}

\org\allbinary\game\layer\special\SpecialDownGameInputProcessor::jclinit();

