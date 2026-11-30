<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\ag\ai\scroller;

class PacePatrolAIFactory extends \java\lang\Object_ implements \org\allbinary\game\ai\ArtificialIntelligenceInterfaceFactoryInterface {
    public static $jci_PacePatrolAIFactory = false;

    public static function jclinit() {
        if (self::$jci_PacePatrolAIFactory) {
            return;
        }
        self::$jci_PacePatrolAIFactory = true;
    }

    public function initFields_PacePatrolAIFactory() {
        return $this;
    }

    public function jinit_PacePatrolAIFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_PacePatrolAIFactory();
        return $this;
    }
    public function getInstance_3($hashtable, $ownerLayerInterface, $gameInput) {
        $hashtable->put_2(\org\allbinary\game\ag\ai\scroller\BasePatrolAI::$MAX_DISTANCE, \org\allbinary\logic\math\SmallIntegerSingletonFactory::getInstance_0()->getAt_1(220));
        return (new \org\allbinary\game\ag\ai\scroller\PacePatrolAI())->jinit_PacePatrolAI_3($hashtable, $ownerLayerInterface, $gameInput);
    }
}

\org\allbinary\game\ag\ai\scroller\PacePatrolAIFactory::jclinit();

