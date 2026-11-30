<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\ag\ai\scroller;

class RandomPatrolAIFactory extends \java\lang\Object_ implements \org\allbinary\game\ai\ArtificialIntelligenceInterfaceFactoryInterface {
    public static $jci_RandomPatrolAIFactory = false;

    public static function jclinit() {
        if (self::$jci_RandomPatrolAIFactory) {
            return;
        }
        self::$jci_RandomPatrolAIFactory = true;
    }

    public function initFields_RandomPatrolAIFactory() {
        return $this;
    }

    public function jinit_RandomPatrolAIFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_RandomPatrolAIFactory();
        return $this;
    }
    public function getInstance_3($hashtable, $ownerLayerInterface, $gameInput) {
        return (new \org\allbinary\game\ag\ai\scroller\RandomPatrolAI())->jinit_RandomPatrolAI_3($hashtable, $ownerLayerInterface, $gameInput);
    }
}

\org\allbinary\game\ag\ai\scroller\RandomPatrolAIFactory::jclinit();

