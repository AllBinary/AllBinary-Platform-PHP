<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\system\hardware;

class HardwareFactory extends \java\lang\Object_ {
    public $logUtil = null;
    public $tsUtil = null;
    public static $jci_HardwareFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_HardwareFactory) {
            return;
        }
        self::$jci_HardwareFactory = true;
        self::$instance = (new \org\allbinary\logic\system\hardware\HardwareFactory())->jinit_HardwareFactory_0();
    }

    public function initFields_HardwareFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->tsUtil = \org\allbinary\TsUtil::getInstance_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_HardwareFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_HardwareFactory();
        return $this;
    }
    public function getInstance_1($os) {
        try {
            $operatingSystems = \org\allbinary\logic\system\os\OperatingSystems::getInstance_0();
            if (($this->tsUtil->compareTo_2($os->getName_0(), $operatingSystems->ANDROID) == 0)) {
                return (new \org\allbinary\logic\system\hardware\android\AndroidHardware())->jinit_AndroidHardware_0();
            } else if (($this->tsUtil->compareTo_2($os->getName_0(), $operatingSystems->HARMONY) == 0)) {
                return (new \org\allbinary\logic\system\hardware\android\AndroidHardware())->jinit_AndroidHardware_0();
            }
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1(('No Hardware Imp for: ' . \JR::s($os->getName_0()))));
        } catch (\Throwable $jxN68701) {
            $jcN68701 = \JR::caught($jxN68701);
            if (($jcN68701 instanceof \java\lang\Exception)) {
                $e = $jcN68701;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $this->logUtil->put_4('Ignoring Exception Returning NoHardware', $this, $commonStrings->GET_INSTANCE, $e);
            return (new \org\allbinary\logic\system\hardware\NoHardware())->jinit_NoHardware_0();
            } else {
                throw $jxN68701;
            }
        }
    }
}

\org\allbinary\logic\system\hardware\HardwareFactory::jclinit();

