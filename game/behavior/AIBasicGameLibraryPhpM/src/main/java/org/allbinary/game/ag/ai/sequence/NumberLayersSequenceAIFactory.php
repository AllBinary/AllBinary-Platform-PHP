<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\ag\ai\sequence;

class NumberLayersSequenceAIFactory extends \java\lang\Object_ {
    public static $jci_NumberLayersSequenceAIFactory = false;

    public static function jclinit() {
        if (self::$jci_NumberLayersSequenceAIFactory) {
            return;
        }
        self::$jci_NumberLayersSequenceAIFactory = true;
    }

    public function initFields_NumberLayersSequenceAIFactory() {
        return $this;
    }

    public function jinit_NumberLayersSequenceAIFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_NumberLayersSequenceAIFactory();
        return $this;
    }
    public function getInstance_4($numberOfEnemiesLeft, $artificialIntelligenceInterface, $ownerLayerInterface, $gameInput) {
        return (new \org\allbinary\game\ag\ai\sequence\NumberLayersSequenceAI())->jinit_NumberLayersSequenceAI_4($numberOfEnemiesLeft, $artificialIntelligenceInterface, $ownerLayerInterface, $gameInput);
    }
}

\org\allbinary\game\ag\ai\sequence\NumberLayersSequenceAIFactory::jclinit();

