<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\special;

class Special1GameInputProcessor extends \org\allbinary\game\layer\special\SpecialGameInputProcessor {
    public static $jci_Special1GameInputProcessor = false;

    public static function jclinit() {
        if (self::$jci_Special1GameInputProcessor) {
            return;
        }
        self::$jci_Special1GameInputProcessor = true;
    }

    public function initFields_Special1GameInputProcessor() {
        return $this;
    }
    public function jinit_Special1GameInputProcessor_1($collidableDestroyableDamageableLayer) {
        $this->jinit_SpecialGameInputProcessor_1($collidableDestroyableDamageableLayer);
        $this->initFields_Special1GameInputProcessor();
        return $this;
    }
    public function processEvent_2($allbinaryLayerManager, $gameKeyEvent) {
        $this->collidableDestroyableDamageableLayer->special1_2($allbinaryLayerManager, $gameKeyEvent);
    }
}

\org\allbinary\game\layer\special\Special1GameInputProcessor::jclinit();

