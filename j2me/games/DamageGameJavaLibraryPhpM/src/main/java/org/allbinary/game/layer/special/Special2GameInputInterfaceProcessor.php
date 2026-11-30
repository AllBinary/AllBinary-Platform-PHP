<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\special;

class Special2GameInputInterfaceProcessor extends \org\allbinary\game\layer\special\SpecialGameInputInterfaceProcessor {
    public static $jci_Special2GameInputInterfaceProcessor = false;

    public static function jclinit() {
        if (self::$jci_Special2GameInputInterfaceProcessor) {
            return;
        }
        self::$jci_Special2GameInputInterfaceProcessor = true;
    }

    public function initFields_Special2GameInputInterfaceProcessor() {
        return $this;
    }
    public function jinit_Special2GameInputInterfaceProcessor_1($collidableDestroyableDamageableLayer) {
        $this->jinit_SpecialGameInputInterfaceProcessor_1($collidableDestroyableDamageableLayer);
        $this->initFields_Special2GameInputInterfaceProcessor();
        return $this;
    }
    public function processEvent_2($allbinaryLayerManager, $gameKeyEvent) {
        $this->specialGameInputInterface->special2_2($allbinaryLayerManager, $gameKeyEvent);
    }
}

\org\allbinary\game\layer\special\Special2GameInputInterfaceProcessor::jclinit();

