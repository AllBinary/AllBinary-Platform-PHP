<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\special;

class Special3GameInputProcessor extends \org\allbinary\game\layer\special\SpecialGameInputProcessor {
    public static $jci_Special3GameInputProcessor = false;

    public static function jclinit() {
        if (self::$jci_Special3GameInputProcessor) {
            return;
        }
        self::$jci_Special3GameInputProcessor = true;
    }

    public function initFields_Special3GameInputProcessor() {
        return $this;
    }
    public function jinit_Special3GameInputProcessor_1($collidableDestroyableDamageableLayer) {
        $this->jinit_SpecialGameInputProcessor_1($collidableDestroyableDamageableLayer);
        $this->initFields_Special3GameInputProcessor();
        return $this;
    }
    public function processEvent_2($allbinaryLayerManager, $gameKeyEvent) {
        $this->collidableDestroyableDamageableLayer->special3_2($allbinaryLayerManager, $gameKeyEvent);
    }
}

\org\allbinary\game\layer\special\Special3GameInputProcessor::jclinit();

