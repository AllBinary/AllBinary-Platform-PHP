<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\robot\osgi;

class InputAutomationRobotInterfaceWrapper extends \java\lang\Object_ {
    public $inputRobotInterface = null;
    public static $jci_InputAutomationRobotInterfaceWrapper = false;

    public static function jclinit() {
        if (self::$jci_InputAutomationRobotInterfaceWrapper) {
            return;
        }
        self::$jci_InputAutomationRobotInterfaceWrapper = true;
    }

    public function initFields_InputAutomationRobotInterfaceWrapper() {
        return $this;
    }
    public function jinit_InputAutomationRobotInterfaceWrapper_1($inputRobotInterface) {
        $this->jinit_Object_0();
        $this->initFields_InputAutomationRobotInterfaceWrapper();
        $this->setInputRobotInterface_1($inputRobotInterface);
        return $this;
    }
    public function getInputRobotInterface_0() {
        return $this->inputRobotInterface;
    }
    public function setInputRobotInterface_1($inputRobotInterface) {
        $this->inputRobotInterface = $inputRobotInterface;
    }
}

\org\allbinary\input\automation\robot\osgi\InputAutomationRobotInterfaceWrapper::jclinit();

