<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\special;

class SpecialAnalogLeftTriggerGameInputProcessor extends \org\allbinary\game\layer\special\SpecialGameInputProcessor {
    public static $jci_SpecialAnalogLeftTriggerGameInputProcessor = false;

    public static function jclinit() {
        if (self::$jci_SpecialAnalogLeftTriggerGameInputProcessor) {
            return;
        }
        self::$jci_SpecialAnalogLeftTriggerGameInputProcessor = true;
    }

    public function initFields_SpecialAnalogLeftTriggerGameInputProcessor() {
        return $this;
    }
    public function jinit_SpecialAnalogLeftTriggerGameInputProcessor_1($collidableDestroyableDamageableLayer) {
        $this->jinit_SpecialGameInputProcessor_1($collidableDestroyableDamageableLayer);
        $this->initFields_SpecialAnalogLeftTriggerGameInputProcessor();
        return $this;
    }
    public function processAnalog_3($allbinaryLayerManager, $gameKeyEvent, $yAnalogValue) {
        $this->collidableDestroyableDamageableLayer->leftTrigger_3($allbinaryLayerManager, $gameKeyEvent, $yAnalogValue);
    }
}

\org\allbinary\game\layer\special\SpecialAnalogLeftTriggerGameInputProcessor::jclinit();

