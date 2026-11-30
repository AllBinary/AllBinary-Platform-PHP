<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\special;

class SpecialAnalogRightGameInputProcessor extends \org\allbinary\game\layer\special\SpecialGameInputProcessor {
    public static $jci_SpecialAnalogRightGameInputProcessor = false;

    public static function jclinit() {
        if (self::$jci_SpecialAnalogRightGameInputProcessor) {
            return;
        }
        self::$jci_SpecialAnalogRightGameInputProcessor = true;
    }

    public function initFields_SpecialAnalogRightGameInputProcessor() {
        return $this;
    }
    public function jinit_SpecialAnalogRightGameInputProcessor_1($collidableDestroyableDamageableLayer) {
        $this->jinit_SpecialGameInputProcessor_1($collidableDestroyableDamageableLayer);
        $this->initFields_SpecialAnalogRightGameInputProcessor();
        return $this;
    }
    public function processAnalog_3($allbinaryLayerManager, $gameKeyEvent, $xAnalogValue) {
        $this->collidableDestroyableDamageableLayer->rightAnalog_1($xAnalogValue);
    }
}

\org\allbinary\game\layer\special\SpecialAnalogRightGameInputProcessor::jclinit();

