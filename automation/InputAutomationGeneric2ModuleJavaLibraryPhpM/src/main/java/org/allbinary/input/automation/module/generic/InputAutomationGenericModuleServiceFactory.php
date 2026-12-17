<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\module\generic;

class InputAutomationGenericModuleServiceFactory extends \org\allbinary\input\automation\module\osgi\InputAutomationModuleServiceFactory {
    public $logUtil = null;
    public static $jci_InputAutomationGenericModuleServiceFactory = false;
    public static $inputAutomationGenericModuleServiceFactory = null;

    public static function jclinit() {
        if (self::$jci_InputAutomationGenericModuleServiceFactory) {
            return;
        }
        self::$jci_InputAutomationGenericModuleServiceFactory = true;
        self::$inputAutomationGenericModuleServiceFactory = (new \org\allbinary\input\automation\module\generic\InputAutomationGenericModuleServiceFactory())->jinit_InputAutomationGenericModuleServiceFactory_0();
    }

    public function initFields_InputAutomationGenericModuleServiceFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_InputAutomationGenericModuleServiceFactory_0() {
        $this->jinit_InputAutomationModuleServiceFactory_0();
        $this->initFields_InputAutomationGenericModuleServiceFactory();
        try {
            $inputAutomationModuleInterfaceArray = \JR::newArray(1, null);
            $inputAutomationModuleInterfaceArray[0] = (new \org\allbinary\input\automation\module\generic\GenericModuleFactory())->jinit_GenericModuleFactory_0();
            $this->setInputAutomationModuleInterfaceArray_1($inputAutomationModuleInterfaceArray);
        } catch (\Throwable $jxN67669) {
            $jcN67669 = \JR::caught($jxN67669);
            if (($jcN67669 instanceof \java\lang\Exception)) {
                $e = $jcN67669;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->CONSTRUCTOR, $e);
            } else {
                throw $jxN67669;
            }
        }
        return $this;
    }
    public static function getInstance_0() {
        return self::$inputAutomationGenericModuleServiceFactory;
    }
}

\org\allbinary\input\automation\module\generic\InputAutomationGenericModuleServiceFactory::jclinit();

