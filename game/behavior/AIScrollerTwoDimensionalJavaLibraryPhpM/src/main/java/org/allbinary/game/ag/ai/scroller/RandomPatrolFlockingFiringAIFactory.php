<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\ag\ai\scroller;

class RandomPatrolFlockingFiringAIFactory extends \java\lang\Object_ implements \org\allbinary\game\ai\ArtificialIntelligenceInterfaceFactoryInterface {
    public static $jci_RandomPatrolFlockingFiringAIFactory = false;

    public static function jclinit() {
        if (self::$jci_RandomPatrolFlockingFiringAIFactory) {
            return;
        }
        self::$jci_RandomPatrolFlockingFiringAIFactory = true;
    }

    public function initFields_RandomPatrolFlockingFiringAIFactory() {
        return $this;
    }

    public function jinit_RandomPatrolFlockingFiringAIFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_RandomPatrolFlockingFiringAIFactory();
        return $this;
    }
    public function getInstance_3($hashtable, $ownerLayerInterface, $gameInput) {
        $artificialIntelligenceInterface = \JR::newArray(2, null);
        $artificialIntelligenceInterface[0] = (new \org\allbinary\game\ag\ai\scroller\RandomPatrolAI())->jinit_RandomPatrolAI_3($hashtable, $ownerLayerInterface, $gameInput);
        $artificialIntelligenceInterface[1] = (new \org\allbinary\game\ag\ai\scroller\TimedFireAI())->jinit_TimedFireAI_3(1800, $ownerLayerInterface, $gameInput);
        return (new \org\allbinary\game\ag\ai\ArrayAI())->jinit_ArrayAI_3($artificialIntelligenceInterface, $ownerLayerInterface, $gameInput);
    }
}

\org\allbinary\game\ag\ai\scroller\RandomPatrolFlockingFiringAIFactory::jclinit();

