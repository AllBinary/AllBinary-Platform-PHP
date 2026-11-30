<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\special;

class Special5GameInputProcessor extends \org\allbinary\game\layer\special\SpecialGameInputProcessor {
    public static $jci_Special5GameInputProcessor = false;

    public static function jclinit() {
        if (self::$jci_Special5GameInputProcessor) {
            return;
        }
        self::$jci_Special5GameInputProcessor = true;
    }

    public function initFields_Special5GameInputProcessor() {
        return $this;
    }
    public function jinit_Special5GameInputProcessor_1($collidableDestroyableDamageableLayer) {
        $this->jinit_SpecialGameInputProcessor_1($collidableDestroyableDamageableLayer);
        $this->initFields_Special5GameInputProcessor();
        return $this;
    }
    public function processEvent_2($allbinaryLayerManager, $gameKeyEvent) {
        $this->collidableDestroyableDamageableLayer->special5_2($allbinaryLayerManager, $gameKeyEvent);
    }
}

\org\allbinary\game\layer\special\Special5GameInputProcessor::jclinit();

