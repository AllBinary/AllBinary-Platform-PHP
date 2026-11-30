<?php
// Generated Code Do Not Modify
namespace bundle\input\automation\module\generic;

class InputAutomationGenericModuleBundleActivator extends \org\allbinary\input\automation\module\osgi\InputAutomationModuleBundleActivator {
    public static $jci_InputAutomationGenericModuleBundleActivator = false;

    public static function jclinit() {
        if (self::$jci_InputAutomationGenericModuleBundleActivator) {
            return;
        }
        self::$jci_InputAutomationGenericModuleBundleActivator = true;
    }

    public function initFields_InputAutomationGenericModuleBundleActivator() {
        return $this;
    }
    public function jinit_InputAutomationGenericModuleBundleActivator_0() {
        $this->jinit_InputAutomationModuleBundleActivator_0();
        $this->initFields_InputAutomationGenericModuleBundleActivator();
        return $this;
    }
    public function init_0() {
        $inputAutomationGenericModuleServiceFactory = \org\allbinary\input\automation\module\generic\InputAutomationGenericModuleServiceFactory::getInstance_0();
        $this->setInputAutomationModuleInterface_1($inputAutomationGenericModuleServiceFactory->getInputAutomationModuleInterfaceArray_0());
        $this->setServiceFactory_1($inputAutomationGenericModuleServiceFactory);
    }
}

\bundle\input\automation\module\generic\InputAutomationGenericModuleBundleActivator::jclinit();

