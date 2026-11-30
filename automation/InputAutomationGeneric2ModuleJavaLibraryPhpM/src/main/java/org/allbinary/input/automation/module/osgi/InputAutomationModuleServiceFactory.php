<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\module\osgi;

class InputAutomationModuleServiceFactory extends \java\lang\Object_ implements \org\osgi\framework\ServiceFactory {
    public $logUtil = null;
    public $commonStrings = null;
    public $inputAutomationModuleInterfaceArray = null;
    public static $jci_InputAutomationModuleServiceFactory = false;

    public static function jclinit() {
        if (self::$jci_InputAutomationModuleServiceFactory) {
            return;
        }
        self::$jci_InputAutomationModuleServiceFactory = true;
    }

    public function initFields_InputAutomationModuleServiceFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }
    public function jinit_InputAutomationModuleServiceFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_InputAutomationModuleServiceFactory();
        return $this;
    }
    public function getService_2($bundle, $registration) {
        $this->logUtil->putF_3($this->commonStrings->START, $this, 'getService');
        return (new \bundle\input\automation\module\InputAutomationModuleService())->jinit_InputAutomationModuleService_1($this->getInputAutomationModuleInterfaceArray_0());
    }
    public function ungetService_3($bundle, $registration, $service) {
    }
    public function getInputAutomationModuleInterfaceArray_0() {
        return $this->inputAutomationModuleInterfaceArray;
    }
    public function setInputAutomationModuleInterfaceArray_1($inputAutomationModuleInterfaceArray) {
        $this->inputAutomationModuleInterfaceArray = $inputAutomationModuleInterfaceArray;
    }
}

\org\allbinary\input\automation\module\osgi\InputAutomationModuleServiceFactory::jclinit();

