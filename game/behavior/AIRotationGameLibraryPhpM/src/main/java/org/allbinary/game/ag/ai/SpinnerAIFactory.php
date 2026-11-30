<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\ag\ai;

class SpinnerAIFactory extends \java\lang\Object_ implements \org\allbinary\game\ai\ArtificialIntelligenceInterfaceFactoryInterface {
    public static $jci_SpinnerAIFactory = false;

    public static function jclinit() {
        if (self::$jci_SpinnerAIFactory) {
            return;
        }
        self::$jci_SpinnerAIFactory = true;
    }

    public function initFields_SpinnerAIFactory() {
        return $this;
    }

    public function jinit_SpinnerAIFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_SpinnerAIFactory();
        return $this;
    }
    public function getInstance_3($hashtable, $ownerLayerInterface, $gameInput) {
        $direction = \JR::arr([\javax\microedition\lcdui\Canvas::$LEFT]);
        return (new \org\allbinary\game\ag\ai\SpinnerAI())->jinit_SpinnerAI_3($direction, $ownerLayerInterface, $gameInput);
    }
}

\org\allbinary\game\ag\ai\SpinnerAIFactory::jclinit();

