<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\actions\script\condition\processors\input;

class KeyboardInputAutomationProcessor extends \java\lang\Object_ {
    public static $jci_KeyboardInputAutomationProcessor = false;

    public static function jclinit() {
        if (self::$jci_KeyboardInputAutomationProcessor) {
            return;
        }
        self::$jci_KeyboardInputAutomationProcessor = true;
    }

    public function initFields_KeyboardInputAutomationProcessor() {
        return $this;
    }
    public function jinit_KeyboardInputAutomationProcessor_0() {
        $this->jinit_Object_0();
        $this->initFields_KeyboardInputAutomationProcessor();
        return $this;
    }
    public static function process_1($keyActionScriptInputInterface) {
        $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $logUtil->putF_3((\JR::s(\org\allbinary\string\CommonLabels::getInstance_0()->START) . \JR::s($keyActionScriptInputInterface->toString_0())), 'KeyInputAutomationProcessor', $commonStrings->PROCESS);
        $inputRobotInterface = $keyActionScriptInputInterface->getInputRobotInterface_0();
        $integer = $keyActionScriptInputInterface->getKeyArray_0();
        if (($keyActionScriptInputInterface->getDelayBetweenKeys_0() == 0)) {
            $index = 0;
            for (; ($index < \count($keyActionScriptInputInterface->getKeyArray_0())); $index = \JR::i32($index + 1)) {
                if ($keyActionScriptInputInterface->isPress_0()) {
                    $inputRobotInterface->keyPress_1($integer[$index]);
                }
            }
            \java\lang\Thread::sleep_1($keyActionScriptInputInterface->getTime_0());
            $index = \JR::i32(\count($keyActionScriptInputInterface->getKeyArray_0()) - 1);
            for (; ($index >= 0); $index = \JR::i32($index - 1)) {
                if ($keyActionScriptInputInterface->isRelease_0()) {
                    $inputRobotInterface->keyRelease_1($integer[$index]);
                }
            }
        } else {
            $index = 0;
            for (; ($index < \count($keyActionScriptInputInterface->getKeyArray_0())); $index = \JR::i32($index + 1)) {
                if ($keyActionScriptInputInterface->isPress_0()) {
                    $inputRobotInterface->keyPress_1($integer[$index]);
                }
                \java\lang\Thread::sleep_1($keyActionScriptInputInterface->getTime_0());
                if ($keyActionScriptInputInterface->isRelease_0()) {
                    $inputRobotInterface->keyRelease_1($integer[$index]);
                }
                $timeHelper = (new \org\allbinary\time\TimeDelayHelper())->jinit_TimeDelayHelper_1($keyActionScriptInputInterface->getDelayBetweenKeys_0());
                $toLong = 0;
                while (((!$timeHelper->isTimeTNT_0()) || ($toLong > 6000))) {
                    $toLong = \JR::i32($toLong + 1);
                    \java\lang\Thread::sleep_1(50);
                }
            }
        }
    }
}

\org\allbinary\input\automation\actions\script\condition\processors\input\KeyboardInputAutomationProcessor::jclinit();

