<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\system\security\licensing;

class InputAutomationClientInformationFactory extends \java\lang\Object_ {
    public static $jci_InputAutomationClientInformationFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_InputAutomationClientInformationFactory) {
            return;
        }
        self::$jci_InputAutomationClientInformationFactory = true;
        self::$instance = (new \org\allbinary\logic\system\security\licensing\InputAutomationClientInformation())->jinit_InputAutomationClientInformation_0();
    }

    public function initFields_InputAutomationClientInformationFactory() {
        return $this;
    }

    public function jinit_InputAutomationClientInformationFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_InputAutomationClientInformationFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\logic\system\security\licensing\InputAutomationClientInformationFactory::jclinit();

