<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\system\hardware;

class HardwareFactory extends \java\lang\Object_ {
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
    public static function getInstance_1($os) {
        try {
            $operatingSystems = \org\allbinary\logic\system\os\OperatingSystems::getInstance_0();
            if ((\JS::compareTo_1($os->getName_0(), $operatingSystems->LINUX) == 0)) {
                return (new \org\allbinary\logic\system\hardware\linux\LinuxHardware())->jinit_LinuxHardware_0();
            } else if ((\JS::indexOf_1($os->getName_0(), $operatingSystems->WINDOWS) >= 0)) {
                return (new \org\allbinary\logic\system\hardware\windows\WindowsHardware())->jinit_WindowsHardware_0();
            }
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1(('No Hardware Imp for: ' . \JR::s($os->getName_0()))));
        } catch (\Throwable $jxN68201) {
            $jcN68201 = \JR::caught($jxN68201);
            if (($jcN68201 instanceof \java\lang\Exception)) {
                $e = $jcN68201;
            throw \JR::t($e);
            } else {
                throw $jxN68201;
            }
        }
    }
}

\org\allbinary\logic\system\hardware\HardwareFactory::jclinit();

