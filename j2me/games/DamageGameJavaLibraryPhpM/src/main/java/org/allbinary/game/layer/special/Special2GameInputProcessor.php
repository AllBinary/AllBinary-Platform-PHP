<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\special;

class Special2GameInputProcessor extends \org\allbinary\game\layer\special\SpecialGameInputProcessor {
    public static $jci_Special2GameInputProcessor = false;

    public static function jclinit() {
        if (self::$jci_Special2GameInputProcessor) {
            return;
        }
        self::$jci_Special2GameInputProcessor = true;
    }

    public function initFields_Special2GameInputProcessor() {
        return $this;
    }
    public function jinit_Special2GameInputProcessor_1($collidableDestroyableDamageableLayer) {
        $this->jinit_SpecialGameInputProcessor_1($collidableDestroyableDamageableLayer);
        $this->initFields_Special2GameInputProcessor();
        return $this;
    }
    public function processEvent_2($allbinaryLayerManager, $gameKeyEvent) {
        $this->collidableDestroyableDamageableLayer->special2_2($allbinaryLayerManager, $gameKeyEvent);
    }
}

\org\allbinary\game\layer\special\Special2GameInputProcessor::jclinit();

