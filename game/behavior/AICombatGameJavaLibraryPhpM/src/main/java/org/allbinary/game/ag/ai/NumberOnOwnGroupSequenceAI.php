<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\ag\ai;

class NumberOnOwnGroupSequenceAI extends \org\allbinary\game\ag\ai\sequence\SequenceAI {
    public $numberOnSameTeam = null;
    public static $jci_NumberOnOwnGroupSequenceAI = false;

    public static function jclinit() {
        if (self::$jci_NumberOnOwnGroupSequenceAI) {
            return;
        }
        self::$jci_NumberOnOwnGroupSequenceAI = true;
    }

    public function initFields_NumberOnOwnGroupSequenceAI() {
        return $this;
    }
    public function jinit_NumberOnOwnGroupSequenceAI_4($numberOnSameTeam, $artificialIntelligenceInterface, $ownerLayerInterface, $gameInput) {
        $this->jinit_SequenceAI_3($artificialIntelligenceInterface, $ownerLayerInterface, $gameInput);
        $this->initFields_NumberOnOwnGroupSequenceAI();
        $this->numberOnSameTeam = $numberOnSameTeam;
        return $this;
    }
    public function processAI_1($allBinaryLayerManager) {
        $layerInterface = $this->getOwnerLayerInterface_0();
        $index = $this->getIndex_0();
        if ((\count($this->numberOnSameTeam) > $index)) {
            $size = \org\allbinary\game\layer\identification\GroupLayerManagerListener::getInstance_0()->getGroupSizeFromInterface_1($layerInterface);
            if ((\JV::intValue_0($this->numberOnSameTeam[$index]) > $size)) {
                $this->next_0();
            }
        }
        parent::processAI_1($allBinaryLayerManager);
    }
}

\org\allbinary\game\ag\ai\NumberOnOwnGroupSequenceAI::jclinit();

