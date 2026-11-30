<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\ag\ai;

class ArrayAI extends \org\allbinary\game\ai\BasicAI {
    public $artificialIntelligenceInterfaceArray = null;
    public static $jci_ArrayAI = false;

    public static function jclinit() {
        if (self::$jci_ArrayAI) {
            return;
        }
        self::$jci_ArrayAI = true;
    }

    public function initFields_ArrayAI() {
        return $this;
    }
    public function jinit_ArrayAI_3($artificialIntelligenceInterface, $ownerLayerInterface, $gameInput) {
        $this->jinit_BasicAI_2($ownerLayerInterface, $gameInput);
        $this->initFields_ArrayAI();
        $this->artificialIntelligenceInterfaceArray = $artificialIntelligenceInterface;
        return $this;
    }
    public function processAI_1($allBinaryLayerManager) {
        $size = \count($this->artificialIntelligenceInterfaceArray);
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $this->artificialIntelligenceInterfaceArray[$index]->processAI_1($allBinaryLayerManager);
        }
    }
    public function getArtificialIntelligenceInterface_0() {
        return $this->artificialIntelligenceInterfaceArray;
    }
}

\org\allbinary\game\ag\ai\ArrayAI::jclinit();

