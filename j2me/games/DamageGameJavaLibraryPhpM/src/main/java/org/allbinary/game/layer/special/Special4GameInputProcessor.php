<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\special;

class Special4GameInputProcessor extends \org\allbinary\game\layer\special\SpecialGameInputProcessor {
    public static $jci_Special4GameInputProcessor = false;

    public static function jclinit() {
        if (self::$jci_Special4GameInputProcessor) {
            return;
        }
        self::$jci_Special4GameInputProcessor = true;
    }

    public function initFields_Special4GameInputProcessor() {
        return $this;
    }
    public function jinit_Special4GameInputProcessor_1($collidableDestroyableDamageableLayer) {
        $this->jinit_SpecialGameInputProcessor_1($collidableDestroyableDamageableLayer);
        $this->initFields_Special4GameInputProcessor();
        return $this;
    }
    public function processEvent_2($allbinaryLayerManager, $gameKeyEvent) {
        $this->collidableDestroyableDamageableLayer->special4_2($allbinaryLayerManager, $gameKeyEvent);
    }
}

\org\allbinary\game\layer\special\Special4GameInputProcessor::jclinit();

