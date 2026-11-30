<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\ag\ai;

class NullAI extends \org\allbinary\ai\ArtificialIntelligence {
    public static $jci_NullAI = false;

    public static function jclinit() {
        if (self::$jci_NullAI) {
            return;
        }
        self::$jci_NullAI = true;
    }

    public function initFields_NullAI() {
        return $this;
    }
    public function jinit_NullAI_0() {
        $this->jinit_ArtificialIntelligence_0();
        $this->initFields_NullAI();
        return $this;
    }
    public function processAI_1($allBinaryLayerManager) {
    }
}

\org\allbinary\game\ag\ai\NullAI::jclinit();

