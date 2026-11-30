<?php
// Generated Code Do Not Modify
namespace bundle\input\automation\module;

class InputAutomationModuleService extends \java\lang\Object_ implements \bundle\input\automation\module\InputAutomationModuleServiceInterface {
    public $inputAutomationModuleInterfaceArray = null;
    public static $jci_InputAutomationModuleService = false;

    public static function jclinit() {
        if (self::$jci_InputAutomationModuleService) {
            return;
        }
        self::$jci_InputAutomationModuleService = true;
    }

    public function initFields_InputAutomationModuleService() {
        return $this;
    }
    public function jinit_InputAutomationModuleService_1($inputAutomationModuleInterfaceArray) {
        $this->jinit_Object_0();
        $this->initFields_InputAutomationModuleService();
        $this->setInputAutomationModuleInterfaceArray_1($inputAutomationModuleInterfaceArray);
        return $this;
    }
    public function getInputAutomationModuleInterfaceArray_0() {
        return $this->inputAutomationModuleInterfaceArray;
    }
    public function setInputAutomationModuleInterfaceArray_1($inputAutomationModuleInterfaceArray) {
        $this->inputAutomationModuleInterfaceArray = $inputAutomationModuleInterfaceArray;
    }
}

\bundle\input\automation\module\InputAutomationModuleService::jclinit();

