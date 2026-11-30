<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\ag\ai\sequence;

class ComboSequenceAI extends \org\allbinary\game\ag\ai\sequence\SequenceAI {
    public static $jci_ComboSequenceAI = false;

    public static function jclinit() {
        if (self::$jci_ComboSequenceAI) {
            return;
        }
        self::$jci_ComboSequenceAI = true;
    }

    public function initFields_ComboSequenceAI() {
        return $this;
    }
    public function jinit_ComboSequenceAI_3($artificialIntelligenceInterface, $ownerLayerInterface, $gameInput) {
        $this->jinit_SequenceAI_3($artificialIntelligenceInterface, $ownerLayerInterface, $gameInput);
        $this->initFields_ComboSequenceAI();
        return $this;
    }
    public function processAI_1($allBinaryLayerManager) {
        $artificialIntelligenceInterfaceArray = $this->getArtificialIntelligenceInterface_0();
        $size = \count($artificialIntelligenceInterfaceArray);
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $this->setIndex_1($index);
            parent::processAI_1($allBinaryLayerManager);
        }
    }
}

\org\allbinary\game\ag\ai\sequence\ComboSequenceAI::jclinit();

