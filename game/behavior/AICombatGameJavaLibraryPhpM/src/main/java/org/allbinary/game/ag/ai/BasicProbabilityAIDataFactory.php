<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\ag\ai;

class BasicProbabilityAIDataFactory extends \java\lang\Object_ {
    public static $jci_BasicProbabilityAIDataFactory = false;

    public static function jclinit() {
        if (self::$jci_BasicProbabilityAIDataFactory) {
            return;
        }
        self::$jci_BasicProbabilityAIDataFactory = true;
    }

    public function initFields_BasicProbabilityAIDataFactory() {
        return $this;
    }

    public function jinit_BasicProbabilityAIDataFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_BasicProbabilityAIDataFactory();
        return $this;
    }
    public function getInstance_0() {
        $likelyhoodIntegerArray = \JR::newArray2(\JR::i32(\javax\microedition\lcdui\Canvas::$KEY_NUM9 + 1), 2, null);
        $smallIntegerSingletonFactory = \org\allbinary\logic\math\SmallIntegerSingletonFactory::getInstance_0();
        $likelyhoodIntegerArray[\javax\microedition\lcdui\Canvas::$UP][0] = $smallIntegerSingletonFactory->getAt_1(0);
        $likelyhoodIntegerArray[\javax\microedition\lcdui\Canvas::$UP][1] = $smallIntegerSingletonFactory->getAt_1(10);
        $likelyhoodIntegerArray[\javax\microedition\lcdui\Canvas::$DOWN][0] = $smallIntegerSingletonFactory->getAt_1(10);
        $likelyhoodIntegerArray[\javax\microedition\lcdui\Canvas::$DOWN][1] = $smallIntegerSingletonFactory->getAt_1(14);
        $likelyhoodIntegerArray[\javax\microedition\lcdui\Canvas::$LEFT][0] = $smallIntegerSingletonFactory->getAt_1(14);
        $likelyhoodIntegerArray[\javax\microedition\lcdui\Canvas::$LEFT][1] = $smallIntegerSingletonFactory->getAt_1(18);
        $likelyhoodIntegerArray[\javax\microedition\lcdui\Canvas::$RIGHT][0] = $smallIntegerSingletonFactory->getAt_1(18);
        $likelyhoodIntegerArray[\javax\microedition\lcdui\Canvas::$RIGHT][1] = $smallIntegerSingletonFactory->getAt_1(22);
        $likelyhoodIntegerArray[\javax\microedition\lcdui\Canvas::$KEY_NUM7][0] = $smallIntegerSingletonFactory->getAt_1(22);
        $likelyhoodIntegerArray[\javax\microedition\lcdui\Canvas::$KEY_NUM7][1] = $smallIntegerSingletonFactory->getAt_1(26);
        $likelyhoodIntegerArray[\javax\microedition\lcdui\Canvas::$KEY_NUM9][0] = $smallIntegerSingletonFactory->getAt_1(26);
        $likelyhoodIntegerArray[\javax\microedition\lcdui\Canvas::$KEY_NUM9][1] = $smallIntegerSingletonFactory->getAt_1(30);
        $likelyhoodIntegerArray[\javax\microedition\lcdui\Canvas::$KEY_NUM1][0] = $smallIntegerSingletonFactory->getAt_1(30);
        $likelyhoodIntegerArray[\javax\microedition\lcdui\Canvas::$KEY_NUM1][1] = $smallIntegerSingletonFactory->getAt_1(40);
        $repeatLikelyhoodIntegerArray = \JR::newArray(\JR::i32(\javax\microedition\lcdui\Canvas::$KEY_NUM9 + 1), null);
        $repeatLikelyhoodIntegerArray[\javax\microedition\lcdui\Canvas::$UP] = $smallIntegerSingletonFactory->getAt_1(0);
        $repeatLikelyhoodIntegerArray[\javax\microedition\lcdui\Canvas::$DOWN] = $smallIntegerSingletonFactory->getAt_1(0);
        $repeatLikelyhoodIntegerArray[\javax\microedition\lcdui\Canvas::$LEFT] = $smallIntegerSingletonFactory->getAt_1(0);
        $repeatLikelyhoodIntegerArray[\javax\microedition\lcdui\Canvas::$RIGHT] = $smallIntegerSingletonFactory->getAt_1(0);
        $repeatLikelyhoodIntegerArray[\javax\microedition\lcdui\Canvas::$KEY_NUM7] = $smallIntegerSingletonFactory->getAt_1(0);
        $repeatLikelyhoodIntegerArray[\javax\microedition\lcdui\Canvas::$KEY_NUM9] = $smallIntegerSingletonFactory->getAt_1(0);
        $repeatLikelyhoodIntegerArray[\javax\microedition\lcdui\Canvas::$KEY_NUM1] = $smallIntegerSingletonFactory->getAt_1(10);
        $inputProbability = (new \org\allbinary\game\ag\ai\InputProbability())->jinit_InputProbability_4($likelyhoodIntegerArray, $repeatLikelyhoodIntegerArray, 42, \org\allbinary\time\NoTimeDelayHelper::$SINGLETON);
        return $inputProbability->toHashtable_0();
    }
}

\org\allbinary\game\ag\ai\BasicProbabilityAIDataFactory::jclinit();

