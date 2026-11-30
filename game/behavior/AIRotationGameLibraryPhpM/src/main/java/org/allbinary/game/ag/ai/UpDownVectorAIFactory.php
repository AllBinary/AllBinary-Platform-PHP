<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\ag\ai;

class UpDownVectorAIFactory extends \java\lang\Object_ implements \org\allbinary\game\ai\ArtificialIntelligenceInterfaceFactoryInterface {
    public static $jci_UpDownVectorAIFactory = false;

    public static function jclinit() {
        if (self::$jci_UpDownVectorAIFactory) {
            return;
        }
        self::$jci_UpDownVectorAIFactory = true;
    }

    public function initFields_UpDownVectorAIFactory() {
        return $this;
    }

    public function jinit_UpDownVectorAIFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_UpDownVectorAIFactory();
        return $this;
    }
    public function getInstance_3($hashtable, $ownerLayerInterface, $gameInput) {
        return (new \org\allbinary\game\ag\ai\UpDownVectorAI())->jinit_UpDownVectorAI_2($ownerLayerInterface, $gameInput);
    }
}

\org\allbinary\game\ag\ai\UpDownVectorAIFactory::jclinit();

