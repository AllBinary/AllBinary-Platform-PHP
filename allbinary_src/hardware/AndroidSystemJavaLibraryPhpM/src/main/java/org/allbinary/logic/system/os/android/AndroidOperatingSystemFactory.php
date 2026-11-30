<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\system\os\android;

class AndroidOperatingSystemFactory extends \java\lang\Object_ {
    public $logUtil = null;
    public $tsUtil = null;
    public static $jci_AndroidOperatingSystemFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_AndroidOperatingSystemFactory) {
            return;
        }
        self::$jci_AndroidOperatingSystemFactory = true;
        self::$instance = (new \org\allbinary\logic\system\os\android\AndroidOperatingSystemFactory())->jinit_AndroidOperatingSystemFactory_0();
    }

    public function initFields_AndroidOperatingSystemFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->tsUtil = \org\allbinary\TsUtil::getInstance_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_AndroidOperatingSystemFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_AndroidOperatingSystemFactory();
        return $this;
    }
    public function getOperatingSystemInstance_0() {
        try {
            $GenericOperatingSystem = null;
            $systemProperties = \org\allbinary\logic\system\os\SystemProperties::getInstance_0();
            $osName = $systemProperties->getName_0();
            if (($this->tsUtil->compareTo_2($osName, \org\allbinary\logic\system\os\OperatingSystems::getInstance_0()->ANDROID) == 0)) {
                $GenericOperatingSystem = (new \org\allbinary\logic\system\os\android\AndroidOS())->jinit_AndroidOS_0();
            } else {
                if (\org\allbinary\logic\system\os\OperatingSystems::getInstance_0()->isUnknownSpecificOSAllowed_0()) {
                    $GenericOperatingSystem = (new \org\allbinary\logic\system\os\android\AndroidOS())->jinit_AndroidOS_0();
                } else {
                    throw \JR::t((new \java\lang\Exception())->jinit_Exception_1(('Specific Android OS Not Supported: ' . \JR::s($osName))));
                }
            }
            return $GenericOperatingSystem;
        } catch (\Throwable $jxN68450) {
            $jcN68450 = \JR::caught($jxN68450);
            if (($jcN68450 instanceof \java\lang\Exception)) {
                $e = $jcN68450;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $this->logUtil->put_4('Failed to get OperatingSystem returning NoOperatingSystem', $this, $commonStrings->GET_INSTANCE, $e);
            return \org\allbinary\logic\system\os\NoOperatingSystem::$NO_OPERATING_SYSTEM;
            } else {
                throw $jxN68450;
            }
        }
    }
}

\org\allbinary\logic\system\os\android\AndroidOperatingSystemFactory::jclinit();

