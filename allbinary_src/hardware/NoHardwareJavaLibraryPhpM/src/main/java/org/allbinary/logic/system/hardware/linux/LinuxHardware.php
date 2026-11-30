<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\system\hardware\linux;

class LinuxHardware extends \java\lang\Object_ implements \org\allbinary\logic\system\hardware\HardwareInterface {
    public static $jci_LinuxHardware = false;

    public static function jclinit() {
        if (self::$jci_LinuxHardware) {
            return;
        }
        self::$jci_LinuxHardware = true;
    }

    public function initFields_LinuxHardware() {
        return $this;
    }
    public function jinit_LinuxHardware_0() {
        $this->jinit_Object_0();
        $this->initFields_LinuxHardware();
        return $this;
    }
    public function getMultimedia_1($index) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function getBridge_1($index) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function getCpu_1($index) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function getEthernet_1($index) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function getFireWire_1($index) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function getHardDriveController_1($index) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function getHardDrive_1($index) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function getMachineAccessControlAddress_1($index) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function getMonitor_1($index) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function getUsb_1($index) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function getVideo_1($index) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function getComponent_1($index) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function toString_0() {
        return \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
    }
    public function compareTo_1($hardwareInterface) {
        return true;
    }
    public function difference_1($hardwareInterface) {
        return \org\allbinary\logic\StdUtil::getInstance_0()->NULL_TABLE;
    }
    public function isNextHardware_1($nextLine) {
        return false;
    }
}

\org\allbinary\logic\system\hardware\linux\LinuxHardware::jclinit();

