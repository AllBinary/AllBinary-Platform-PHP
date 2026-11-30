<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\ag\ai\tactical;

class HorizontalManeuverAIFactory extends \java\lang\Object_ implements \org\allbinary\game\ai\ArtificialIntelligenceInterfaceFactoryInterface {
    public static $jci_HorizontalManeuverAIFactory = false;

    public static function jclinit() {
        if (self::$jci_HorizontalManeuverAIFactory) {
            return;
        }
        self::$jci_HorizontalManeuverAIFactory = true;
    }

    public function initFields_HorizontalManeuverAIFactory() {
        return $this;
    }

    public function jinit_HorizontalManeuverAIFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_HorizontalManeuverAIFactory();
        return $this;
    }
    public function getInstance_3($hashtable, $ownerLayerInterface, $gameInput) {
        return (new \org\allbinary\game\ag\ai\tactical\HorizontalManeuverAI())->jinit_HorizontalManeuverAI_2($ownerLayerInterface, $gameInput);
    }
}

\org\allbinary\game\ag\ai\tactical\HorizontalManeuverAIFactory::jclinit();

