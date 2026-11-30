<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input;

class GameInputProcessorUtil extends \java\lang\Object_ {
    public static $jci_GameInputProcessorUtil = false;

    public static function jclinit() {
        if (self::$jci_GameInputProcessorUtil) {
            return;
        }
        self::$jci_GameInputProcessorUtil = true;
    }

    public function initFields_GameInputProcessorUtil() {
        return $this;
    }

    public function jinit_GameInputProcessorUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_GameInputProcessorUtil();
        return $this;
    }
    public static function init_1($inputProcessorArray) {
        $noInputProcessor = \org\allbinary\game\input\GameInputProcessor::getInstance_0();
        $total = \org\allbinary\game\input\InputFactory::getInstance_0()->MAX;
        $index = 0;
        for (; ($index < $total); $index = \JR::i32($index + 1)) {
            $inputProcessorCanBeNull = $inputProcessorArray[$index];
            if (($inputProcessorCanBeNull === null)) {
                $inputProcessorArray[$index] = $noInputProcessor;
            }
        }
    }
}

\org\allbinary\game\input\GameInputProcessorUtil::jclinit();

