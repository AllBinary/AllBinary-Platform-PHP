<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\osgi;

class InputAutomationServiceFactory extends \java\lang\Object_ implements \org\osgi\framework\ServiceFactory {
    public $logUtil = null;
    public $commonStrings = null;
    public static $jci_InputAutomationServiceFactory = false;
    public static $inputAutomationServiceFactory = null;

    public static function jclinit() {
        if (self::$jci_InputAutomationServiceFactory) {
            return;
        }
        self::$jci_InputAutomationServiceFactory = true;
        self::$inputAutomationServiceFactory = (new \org\allbinary\input\automation\osgi\InputAutomationServiceFactory())->jinit_InputAutomationServiceFactory_0();
    }

    public function initFields_InputAutomationServiceFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }
    public function jinit_InputAutomationServiceFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_InputAutomationServiceFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$inputAutomationServiceFactory;
    }
    public function getService_2($bundle, $registration) {
        $this->logUtil->putF_3($this->commonStrings->START, $this, 'getService');
        return \org\allbinary\input\automation\InputAutomationJFrame::getInstance_0();
    }
    public function ungetService_3($bundle, $registration, $service) {
    }
}

\org\allbinary\input\automation\osgi\InputAutomationServiceFactory::jclinit();

