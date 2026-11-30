<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\special;

class SpecialAnalogLeftGameInputProcessor extends \org\allbinary\game\layer\special\SpecialGameInputProcessor {
    public static $jci_SpecialAnalogLeftGameInputProcessor = false;

    public static function jclinit() {
        if (self::$jci_SpecialAnalogLeftGameInputProcessor) {
            return;
        }
        self::$jci_SpecialAnalogLeftGameInputProcessor = true;
    }

    public function initFields_SpecialAnalogLeftGameInputProcessor() {
        return $this;
    }
    public function jinit_SpecialAnalogLeftGameInputProcessor_1($collidableDestroyableDamageableLayer) {
        $this->jinit_SpecialGameInputProcessor_1($collidableDestroyableDamageableLayer);
        $this->initFields_SpecialAnalogLeftGameInputProcessor();
        return $this;
    }
    public function processAnalog_3($allbinaryLayerManager, $gameKeyEvent, $xAnalogValue) {
        $this->collidableDestroyableDamageableLayer->leftAnalog_1($xAnalogValue);
    }
}

\org\allbinary\game\layer\special\SpecialAnalogLeftGameInputProcessor::jclinit();

