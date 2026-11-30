<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\actions\script\condition\processors\input;

class MouseInputAutomationProcessor extends \java\lang\Object_ {
    public static $jci_MouseInputAutomationProcessor = false;

    public static function jclinit() {
        if (self::$jci_MouseInputAutomationProcessor) {
            return;
        }
        self::$jci_MouseInputAutomationProcessor = true;
    }

    public function initFields_MouseInputAutomationProcessor() {
        return $this;
    }
    public function jinit_MouseInputAutomationProcessor_0() {
        $this->jinit_Object_0();
        $this->initFields_MouseInputAutomationProcessor();
        return $this;
    }
    public static function process_1($mouseActionScriptInputInterface) {
        $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('Start - Processing Mouse Input at: ')->append_1(\JV::toString_0($mouseActionScriptInputInterface->getPoint_0()))->append_1(' clicks: ')->appendint_1($mouseActionScriptInputInterface->getButtonClicks_0())->toString_0(), 'MouseInputAutomationProcessor', $commonStrings->PROCESS);
        $inputRobotInterface = $mouseActionScriptInputInterface->getInputRobotInterface_0();
        if ((($mouseActionScriptInputInterface->getPoint_0()->x != -1) && ($mouseActionScriptInputInterface->getPoint_0()->y != -1))) {
            $inputRobotInterface->mouseMove_1($mouseActionScriptInputInterface->getPoint_0());
        }
        \java\lang\Thread::sleep_1($mouseActionScriptInputInterface->getTime_0());
        if (($mouseActionScriptInputInterface->getButtonClicks_0() != 0)) {
            $inputRobotInterface->mousePress_1($mouseActionScriptInputInterface->getButtonClicks_0());
            \java\lang\Thread::sleep_1($mouseActionScriptInputInterface->getTime_0());
            $inputRobotInterface->mouseRelease_1($mouseActionScriptInputInterface->getButtonClicks_0());
        }
        \java\lang\Thread::sleep_1($mouseActionScriptInputInterface->getTime_0());
    }
}

\org\allbinary\input\automation\actions\script\condition\processors\input\MouseInputAutomationProcessor::jclinit();

