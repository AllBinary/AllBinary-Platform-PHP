<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\ag\ai\tactical;

class BasicRandomAIFactory extends \java\lang\Object_ implements \org\allbinary\game\ai\ArtificialIntelligenceInterfaceFactoryInterface {
    public static $jci_BasicRandomAIFactory = false;

    public static function jclinit() {
        if (self::$jci_BasicRandomAIFactory) {
            return;
        }
        self::$jci_BasicRandomAIFactory = true;
    }

    public function initFields_BasicRandomAIFactory() {
        return $this;
    }

    public function jinit_BasicRandomAIFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_BasicRandomAIFactory();
        return $this;
    }
    public function getInstance_3($hashtable, $ownerLayerInterface, $gameInput) {
        $visitor = $hashtable->get_1(\org\allbinary\game\ai\BasicAI::$AI_VISITOR);
        if (($visitor === null)) {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('No Visitor Provided'));
        }
        $inputProbability = $hashtable->get_1(\org\allbinary\game\ag\ai\InputProbability::$INPUT_PROBABILITY);
        return (new \org\allbinary\game\ag\ai\tactical\BasicRandomAI())->jinit_BasicRandomAI_4($ownerLayerInterface, $gameInput, $inputProbability, $visitor);
    }
}

\org\allbinary\game\ag\ai\tactical\BasicRandomAIFactory::jclinit();

