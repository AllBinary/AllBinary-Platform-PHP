<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\ag\ai;

class HorizontalRotationManeuverAIFactory extends \java\lang\Object_ implements \org\allbinary\game\ai\ArtificialIntelligenceInterfaceFactoryInterface {
    public static $jci_HorizontalRotationManeuverAIFactory = false;

    public static function jclinit() {
        if (self::$jci_HorizontalRotationManeuverAIFactory) {
            return;
        }
        self::$jci_HorizontalRotationManeuverAIFactory = true;
    }

    public function initFields_HorizontalRotationManeuverAIFactory() {
        return $this;
    }

    public function jinit_HorizontalRotationManeuverAIFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_HorizontalRotationManeuverAIFactory();
        return $this;
    }
    public function getInstance_3($hashtable, $ownerLayerInterface, $gameInput) {
        return (new \org\allbinary\game\ag\ai\HorizontaRotationManeuverAI())->jinit_HorizontaRotationManeuverAI_2($ownerLayerInterface, $gameInput);
    }
}

\org\allbinary\game\ag\ai\HorizontalRotationManeuverAIFactory::jclinit();

