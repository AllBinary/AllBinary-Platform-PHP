<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\special;

class SpecialAnalogRightTriggerGameInputProcessor extends \org\allbinary\game\layer\special\SpecialGameInputProcessor {
    public static $jci_SpecialAnalogRightTriggerGameInputProcessor = false;

    public static function jclinit() {
        if (self::$jci_SpecialAnalogRightTriggerGameInputProcessor) {
            return;
        }
        self::$jci_SpecialAnalogRightTriggerGameInputProcessor = true;
    }

    public function initFields_SpecialAnalogRightTriggerGameInputProcessor() {
        return $this;
    }
    public function jinit_SpecialAnalogRightTriggerGameInputProcessor_1($collidableDestroyableDamageableLayer) {
        $this->jinit_SpecialGameInputProcessor_1($collidableDestroyableDamageableLayer);
        $this->initFields_SpecialAnalogRightTriggerGameInputProcessor();
        return $this;
    }
    public function processAnalog_3($allbinaryLayerManager, $gameKeyEvent, $yAnalogValue) {
        $this->collidableDestroyableDamageableLayer->rightTrigger_3($allbinaryLayerManager, $gameKeyEvent, $yAnalogValue);
    }
}

\org\allbinary\game\layer\special\SpecialAnalogRightTriggerGameInputProcessor::jclinit();

