<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\system\os\solaris;

class SolarisOperatingSystemFactory extends \java\lang\Object_ {
    public $logUtil = null;
    public static $jci_SolarisOperatingSystemFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_SolarisOperatingSystemFactory) {
            return;
        }
        self::$jci_SolarisOperatingSystemFactory = true;
        self::$instance = (new \org\allbinary\logic\system\os\solaris\SolarisOperatingSystemFactory())->jinit_SolarisOperatingSystemFactory_0();
    }

    public function initFields_SolarisOperatingSystemFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_SolarisOperatingSystemFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_SolarisOperatingSystemFactory();
        return $this;
    }
    public function getOperatingSystemInstance_0() {
        try {
            $operatingSystems = \org\allbinary\logic\system\os\OperatingSystems::getInstance_0();
            $osName = \org\allbinary\logic\system\os\SystemProperties::getInstance_0()->getName_0();
            $operatingSystemInterface = null;
            if ((\JS::compareTo_1($osName, $operatingSystems->SOLARIS) == 0)) {
                $operatingSystemInterface = (new \org\allbinary\logic\system\os\solaris\SolarisOS())->jinit_SolarisOS_0();
            } else {
                if ($operatingSystems->isUnknownSpecificOSAllowed_0()) {
                    $operatingSystemInterface = (new \org\allbinary\logic\system\os\solaris\SolarisOS())->jinit_SolarisOS_0();
                } else {
                    throw \JR::t((new \java\lang\Exception())->jinit_Exception_1(('Specific Solaris OS Not Supported: ' . \JR::s($osName))));
                }
            }
            return $operatingSystemInterface;
        } catch (\Throwable $jxN69066) {
            $jcN69066 = \JR::caught($jxN69066);
            if (($jcN69066 instanceof \java\lang\Exception)) {
                $e = $jcN69066;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->FACTORYERROR)) {
                $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
                $this->logUtil->put_4($commonStrings->EXCEPTION, $this, $commonStrings->GET_INSTANCE, $e);
            }
            return \org\allbinary\logic\system\os\NoOperatingSystem::$NO_OPERATING_SYSTEM;
            } else {
                throw $jxN69066;
            }
        }
    }
}

\org\allbinary\logic\system\os\solaris\SolarisOperatingSystemFactory::jclinit();

