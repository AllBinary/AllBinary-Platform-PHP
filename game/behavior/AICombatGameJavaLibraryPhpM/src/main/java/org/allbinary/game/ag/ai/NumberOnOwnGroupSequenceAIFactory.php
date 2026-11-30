<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\ag\ai;

class NumberOnOwnGroupSequenceAIFactory extends \java\lang\Object_ {
    public $logUtil = null;
    public static $jci_NumberOnOwnGroupSequenceAIFactory = false;

    public static function jclinit() {
        if (self::$jci_NumberOnOwnGroupSequenceAIFactory) {
            return;
        }
        self::$jci_NumberOnOwnGroupSequenceAIFactory = true;
    }

    public function initFields_NumberOnOwnGroupSequenceAIFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }

    public function jinit_NumberOnOwnGroupSequenceAIFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_NumberOnOwnGroupSequenceAIFactory();
        return $this;
    }
    public function getInstance_4($hashtable, $artificialIntelligenceInterface, $ownerLayerInterface, $gameInput) {
        $integerArray = \org\allbinary\game\ag\ai\NumberInSameGroupSequence::getInstance_0()->NUMBER_ON_SAME_TEAM_SEQUENCE;
        $list = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $index = 0;
        for (; ($index < \count($integerArray)); $index = \JR::i32($index + 1)) {
            $integerCanBeNull = $hashtable->get_1($integerArray[$index]);
            if (($integerCanBeNull === null)) {
                break;
            }
            $list->add_1($integerCanBeNull);
        }
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1('Total AI Properties: ');
        $stringBuffer->appendint_1($list->size_0());
        $stringBuffer->append_1(' == Total AI: ');
        $stringBuffer->appendint_1(\count($artificialIntelligenceInterface));
        $stringBuffer->append_1(' + 1');
        $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->logUtil->putF_3($stringBuffer->toString_0(), $this, $commonStrings->GET_INSTANCE);
        if ((\JR::i32(\count($artificialIntelligenceInterface) - 1) > $list->size_0())) {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Not enough AI properties.'));
        }
        if ((\JR::i32(\count($artificialIntelligenceInterface) - 1) < $list->size_0())) {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Too Many AI properties.'));
        }
        $numberOnSameTeam = \JR::newArray($list->size_0(), null);
        $index = 0;
        for (; ($index < \count($numberOnSameTeam)); $index = \JR::i32($index + 1)) {
            $numberOnSameTeam[$index] = $list->objectArray[$index];
        }
        return (new \org\allbinary\game\ag\ai\NumberOnOwnGroupSequenceAI())->jinit_NumberOnOwnGroupSequenceAI_4($numberOnSameTeam, $artificialIntelligenceInterface, $ownerLayerInterface, $gameInput);
    }
}

\org\allbinary\game\ag\ai\NumberOnOwnGroupSequenceAIFactory::jclinit();

