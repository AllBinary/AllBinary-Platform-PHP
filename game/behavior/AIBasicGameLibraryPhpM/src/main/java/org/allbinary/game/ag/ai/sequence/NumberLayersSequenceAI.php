<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\ag\ai\sequence;

class NumberLayersSequenceAI extends \org\allbinary\game\ag\ai\sequence\SequenceAI {
    public $numberOfLayersLeft = 0;
    public static $jci_NumberLayersSequenceAI = false;

    public static function jclinit() {
        if (self::$jci_NumberLayersSequenceAI) {
            return;
        }
        self::$jci_NumberLayersSequenceAI = true;
    }

    public function initFields_NumberLayersSequenceAI() {
        return $this;
    }
    public function jinit_NumberLayersSequenceAI_4($numberOfEnemiesLeft, $artificialIntelligenceInterface, $ownerLayerInterface, $gameInput) {
        $this->jinit_SequenceAI_3($artificialIntelligenceInterface, $ownerLayerInterface, $gameInput);
        $this->initFields_NumberLayersSequenceAI();
        $this->numberOfLayersLeft = $numberOfEnemiesLeft;
        return $this;
    }
    public function processAI_1($allBinaryLayerManager) {
        if (($this->getIndex_0() == 0)) {
            if (($allBinaryLayerManager->getSize_0() < $this->numberOfLayersLeft)) {
                $this->setIndex_1(1);
            }
        }
        parent::processAI_1($allBinaryLayerManager);
    }
}

\org\allbinary\game\ag\ai\sequence\NumberLayersSequenceAI::jclinit();

