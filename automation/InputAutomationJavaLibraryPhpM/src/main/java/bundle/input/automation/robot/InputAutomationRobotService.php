<?php
// Generated Code Do Not Modify
namespace bundle\input\automation\robot;

class InputAutomationRobotService extends \java\lang\Object_ implements \bundle\input\automation\robot\InputAutomationRobotServiceInterface {
    public $inputRobotInterfaceArray = null;
    public static $jci_InputAutomationRobotService = false;

    public static function jclinit() {
        if (self::$jci_InputAutomationRobotService) {
            return;
        }
        self::$jci_InputAutomationRobotService = true;
    }

    public function initFields_InputAutomationRobotService() {
        return $this;
    }
    public function jinit_InputAutomationRobotService_1($inputRobotInterfaceArray) {
        $this->jinit_Object_0();
        $this->initFields_InputAutomationRobotService();
        $this->setInputRobotInterfaceArray_1($inputRobotInterfaceArray);
        return $this;
    }
    public function getInputRobotInterfaceArray_0() {
        return $this->inputRobotInterfaceArray;
    }
    public function setInputRobotInterfaceArray_1($inputRobotInterfaceArray) {
        $this->inputRobotInterfaceArray = $inputRobotInterfaceArray;
    }
}

\bundle\input\automation\robot\InputAutomationRobotService::jclinit();

