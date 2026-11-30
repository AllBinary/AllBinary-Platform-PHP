<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\special;

class SpecialFireGameInputProcessor extends \org\allbinary\game\layer\special\SpecialGameInputProcessor {
    public static $jci_SpecialFireGameInputProcessor = false;

    public static function jclinit() {
        if (self::$jci_SpecialFireGameInputProcessor) {
            return;
        }
        self::$jci_SpecialFireGameInputProcessor = true;
    }

    public function initFields_SpecialFireGameInputProcessor() {
        return $this;
    }
    public function jinit_SpecialFireGameInputProcessor_1($collidableDestroyableDamageableLayer) {
        $this->jinit_SpecialGameInputProcessor_1($collidableDestroyableDamageableLayer);
        $this->initFields_SpecialFireGameInputProcessor();
        return $this;
    }
    public function processEvent_2($allbinaryLayerManager, $gameKeyEvent) {
        $this->collidableDestroyableDamageableLayer->fire_2($allbinaryLayerManager, $gameKeyEvent);
    }
}

\org\allbinary\game\layer\special\SpecialFireGameInputProcessor::jclinit();

