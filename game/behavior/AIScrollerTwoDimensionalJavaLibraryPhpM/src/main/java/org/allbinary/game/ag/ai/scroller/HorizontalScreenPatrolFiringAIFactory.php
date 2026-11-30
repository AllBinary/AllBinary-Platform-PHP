<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\ag\ai\scroller;

class HorizontalScreenPatrolFiringAIFactory extends \java\lang\Object_ implements \org\allbinary\game\ai\ArtificialIntelligenceInterfaceFactoryInterface {
    public static $jci_HorizontalScreenPatrolFiringAIFactory = false;

    public static function jclinit() {
        if (self::$jci_HorizontalScreenPatrolFiringAIFactory) {
            return;
        }
        self::$jci_HorizontalScreenPatrolFiringAIFactory = true;
    }

    public function initFields_HorizontalScreenPatrolFiringAIFactory() {
        return $this;
    }

    public function jinit_HorizontalScreenPatrolFiringAIFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_HorizontalScreenPatrolFiringAIFactory();
        return $this;
    }
    public function getInstance_3($hashtable, $ownerLayerInterface, $gameInput) {
        return (new \org\allbinary\game\ag\ai\scroller\HorizontalScreenPatrolAI())->jinit_HorizontalScreenPatrolAI_3($hashtable, $ownerLayerInterface, $gameInput);
    }
}

\org\allbinary\game\ag\ai\scroller\HorizontalScreenPatrolFiringAIFactory::jclinit();

