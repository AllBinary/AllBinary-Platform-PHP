<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\ag\ai;

class NullAIFactory extends \java\lang\Object_ implements \org\allbinary\game\ai\ArtificialIntelligenceInterfaceFactoryInterface {
    public static $jci_NullAIFactory = false;
    public static $NULL_AI = null;

    public static function jclinit() {
        if (self::$jci_NullAIFactory) {
            return;
        }
        self::$jci_NullAIFactory = true;
        self::$NULL_AI = (new \org\allbinary\game\ag\ai\NullAI())->jinit_NullAI_0();
    }

    public function initFields_NullAIFactory() {
        return $this;
    }

    public function jinit_NullAIFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_NullAIFactory();
        return $this;
    }
    public function getInstance_3($hashtable, $ownerLayerInterface, $gameInput) {
        return self::$NULL_AI;
    }
    public static function getInstance_0() {
        return self::$NULL_AI;
    }
}

\org\allbinary\game\ag\ai\NullAIFactory::jclinit();

