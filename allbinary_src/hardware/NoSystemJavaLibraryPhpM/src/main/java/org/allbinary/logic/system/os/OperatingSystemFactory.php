<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\system\os;

class OperatingSystemFactory extends \java\lang\Object_ {
    public $logUtil = null;
    public $genericOperatingSystem = null;
    public static $jci_OperatingSystemFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_OperatingSystemFactory) {
            return;
        }
        self::$jci_OperatingSystemFactory = true;
        self::$instance = (new \org\allbinary\logic\system\os\OperatingSystemFactory())->jinit_OperatingSystemFactory_0();
    }

    public function initFields_OperatingSystemFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->genericOperatingSystem = \org\allbinary\logic\system\os\NoOperatingSystem::$NO_OPERATING_SYSTEM;
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_OperatingSystemFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_OperatingSystemFactory();
        return $this;
    }
    public function getOperatingSystemInstance_0() {
        $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        try {
            $osString = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('OperatingSystem Info: ')->append_1($this->genericOperatingSystem->toString_0())->toString_0();
            \java\lang\System::$out->println_1($osString);
            $this->logUtil->putF_3($osString, $this, $commonStrings->GET_INSTANCE);
        } catch (\Throwable $jxN68086) {
            $jcN68086 = \JR::caught($jxN68086);
            if (($jcN68086 instanceof \java\lang\Exception)) {
                $e = $jcN68086;
            $this->logUtil->put_4($commonStrings->EXCEPTION, $this, $commonStrings->GET_INSTANCE, $e);
            } else {
                throw $jxN68086;
            }
        }
        return $this->genericOperatingSystem;
    }
}

\org\allbinary\logic\system\os\OperatingSystemFactory::jclinit();

