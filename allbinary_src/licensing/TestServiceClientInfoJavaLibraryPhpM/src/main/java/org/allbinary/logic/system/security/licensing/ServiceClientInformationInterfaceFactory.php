<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\system\security\licensing;

class ServiceClientInformationInterfaceFactory extends \java\lang\Object_ {
    public static $jci_ServiceClientInformationInterfaceFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ServiceClientInformationInterfaceFactory) {
            return;
        }
        self::$jci_ServiceClientInformationInterfaceFactory = true;
        self::$instance = (new \org\allbinary\logic\system\security\licensing\TestClientInformation())->jinit_TestClientInformation_0();
    }

    public function initFields_ServiceClientInformationInterfaceFactory() {
        return $this;
    }

    public function jinit_ServiceClientInformationInterfaceFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_ServiceClientInformationInterfaceFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\logic\system\security\licensing\ServiceClientInformationInterfaceFactory::jclinit();

