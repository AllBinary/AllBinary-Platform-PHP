<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\configuration;

class InputAutomationConfigurationModuleChangeEvent extends \java\lang\Object_ {
    public $inputAutomationModuleConfiguration = null;
    public static $jci_InputAutomationConfigurationModuleChangeEvent = false;

    public static function jclinit() {
        if (self::$jci_InputAutomationConfigurationModuleChangeEvent) {
            return;
        }
        self::$jci_InputAutomationConfigurationModuleChangeEvent = true;
    }

    public function initFields_InputAutomationConfigurationModuleChangeEvent() {
        return $this;
    }
    public function jinit_InputAutomationConfigurationModuleChangeEvent_1($inputAutomationModuleConfiguration) {
        $this->jinit_Object_0();
        $this->initFields_InputAutomationConfigurationModuleChangeEvent();
        $this->setInputAutomationModuleConfiguration_1($inputAutomationModuleConfiguration);
        return $this;
    }
    public function getInputAutomationModuleConfiguration_0() {
        return $this->inputAutomationModuleConfiguration;
    }
    public function setInputAutomationModuleConfiguration_1($inputAutomationModuleConfiguration) {
        $this->inputAutomationModuleConfiguration = $inputAutomationModuleConfiguration;
    }
}

\org\allbinary\input\automation\configuration\InputAutomationConfigurationModuleChangeEvent::jclinit();

