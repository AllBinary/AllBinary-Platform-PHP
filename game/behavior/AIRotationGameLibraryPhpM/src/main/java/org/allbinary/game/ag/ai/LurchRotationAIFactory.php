<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\ag\ai;

class LurchRotationAIFactory extends \java\lang\Object_ implements \org\allbinary\game\ai\ArtificialIntelligenceInterfaceFactoryInterface {
    public static $jci_LurchRotationAIFactory = false;

    public static function jclinit() {
        if (self::$jci_LurchRotationAIFactory) {
            return;
        }
        self::$jci_LurchRotationAIFactory = true;
    }

    public function initFields_LurchRotationAIFactory() {
        return $this;
    }

    public function jinit_LurchRotationAIFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_LurchRotationAIFactory();
        return $this;
    }
    public function getInstance_3($hashtable, $ownerLayerInterface, $gameInput) {
        return (new \org\allbinary\game\ag\ai\LurchRotationAI())->jinit_LurchRotationAI_2($ownerLayerInterface, $gameInput);
    }
}

\org\allbinary\game\ag\ai\LurchRotationAIFactory::jclinit();

