<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\special;

class SpecialAnalogUpGameInputProcessor extends \org\allbinary\game\layer\special\SpecialGameInputProcessor {
    public static $jci_SpecialAnalogUpGameInputProcessor = false;

    public static function jclinit() {
        if (self::$jci_SpecialAnalogUpGameInputProcessor) {
            return;
        }
        self::$jci_SpecialAnalogUpGameInputProcessor = true;
    }

    public function initFields_SpecialAnalogUpGameInputProcessor() {
        return $this;
    }
    public function jinit_SpecialAnalogUpGameInputProcessor_1($collidableDestroyableDamageableLayer) {
        $this->jinit_SpecialGameInputProcessor_1($collidableDestroyableDamageableLayer);
        $this->initFields_SpecialAnalogUpGameInputProcessor();
        return $this;
    }
    public function processAnalog_3($allbinaryLayerManager, $gameKeyEvent, $yAnalogValue) {
        $this->collidableDestroyableDamageableLayer->upAnalog_1($yAnalogValue);
    }
}

\org\allbinary\game\layer\special\SpecialAnalogUpGameInputProcessor::jclinit();

