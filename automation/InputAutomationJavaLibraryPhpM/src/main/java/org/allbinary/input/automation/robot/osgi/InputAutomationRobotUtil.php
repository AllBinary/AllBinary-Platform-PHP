<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\robot\osgi;

class InputAutomationRobotUtil extends \java\lang\Object_ {
    public static $jci_InputAutomationRobotUtil = false;

    public static function jclinit() {
        if (self::$jci_InputAutomationRobotUtil) {
            return;
        }
        self::$jci_InputAutomationRobotUtil = true;
    }

    public function initFields_InputAutomationRobotUtil() {
        return $this;
    }
    public function jinit_InputAutomationRobotUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_InputAutomationRobotUtil();
        return $this;
    }
    public static function getChangeEvent_1($inputRobotInterface) {
        $inputAutomationRobotInterfaceWrapper = (new \org\allbinary\input\automation\robot\osgi\InputAutomationRobotInterfaceWrapper())->jinit_InputAutomationRobotInterfaceWrapper_1($inputRobotInterface);
        $inputAutomationRobotChangeEvent = (new \org\allbinary\input\automation\robot\osgi\InputAutomationRobotChangeEvent())->jinit_InputAutomationRobotChangeEvent_1($inputAutomationRobotInterfaceWrapper);
        return $inputAutomationRobotChangeEvent;
    }
}

\org\allbinary\input\automation\robot\osgi\InputAutomationRobotUtil::jclinit();

