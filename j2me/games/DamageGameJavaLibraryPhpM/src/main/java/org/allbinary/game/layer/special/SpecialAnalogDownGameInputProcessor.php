<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\special;

class SpecialAnalogDownGameInputProcessor extends \org\allbinary\game\layer\special\SpecialGameInputProcessor {
    public static $jci_SpecialAnalogDownGameInputProcessor = false;

    public static function jclinit() {
        if (self::$jci_SpecialAnalogDownGameInputProcessor) {
            return;
        }
        self::$jci_SpecialAnalogDownGameInputProcessor = true;
    }

    public function initFields_SpecialAnalogDownGameInputProcessor() {
        return $this;
    }
    public function jinit_SpecialAnalogDownGameInputProcessor_1($collidableDestroyableDamageableLayer) {
        $this->jinit_SpecialGameInputProcessor_1($collidableDestroyableDamageableLayer);
        $this->initFields_SpecialAnalogDownGameInputProcessor();
        return $this;
    }
    public function processAnalog_3($allbinaryLayerManager, $gameKeyEvent, $yAnalogValue) {
        $this->collidableDestroyableDamageableLayer->downAnalog_1($yAnalogValue);
    }
}

\org\allbinary\game\layer\special\SpecialAnalogDownGameInputProcessor::jclinit();

