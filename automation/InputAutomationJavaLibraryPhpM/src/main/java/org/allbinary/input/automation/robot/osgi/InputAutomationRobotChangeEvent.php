<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\robot\osgi;

class InputAutomationRobotChangeEvent extends \java\lang\Object_ {
    public $inputAutomationRobotInterfaceWrapper = null;
    public static $jci_InputAutomationRobotChangeEvent = false;

    public static function jclinit() {
        if (self::$jci_InputAutomationRobotChangeEvent) {
            return;
        }
        self::$jci_InputAutomationRobotChangeEvent = true;
    }

    public function initFields_InputAutomationRobotChangeEvent() {
        return $this;
    }
    public function jinit_InputAutomationRobotChangeEvent_1($inputAutomationRobotInterfaceWrapper) {
        $this->jinit_Object_0();
        $this->initFields_InputAutomationRobotChangeEvent();
        $this->setInputAutomationRobotInterfaceWrapper_1($inputAutomationRobotInterfaceWrapper);
        return $this;
    }
    public function getInputAutomationRobotInterfaceWrapper_0() {
        return $this->inputAutomationRobotInterfaceWrapper;
    }
    public function setInputAutomationRobotInterfaceWrapper_1($inputAutomationRobotInterfaceWrapper) {
        $this->inputAutomationRobotInterfaceWrapper = $inputAutomationRobotInterfaceWrapper;
    }
}

\org\allbinary\input\automation\robot\osgi\InputAutomationRobotChangeEvent::jclinit();

