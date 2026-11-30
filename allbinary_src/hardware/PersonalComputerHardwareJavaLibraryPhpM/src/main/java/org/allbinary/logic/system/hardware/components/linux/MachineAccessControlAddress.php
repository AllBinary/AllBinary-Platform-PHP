<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\system\hardware\components\linux;

class MachineAccessControlAddress extends \java\lang\Object_ implements \org\allbinary\logic\system\hardware\components\interfaces\HardwareComponentInterface, \org\allbinary\logic\system\hardware\components\interfaces\MachineAccessControlAddressInterface {
    public static $jci_MachineAccessControlAddress = false;

    public static function jclinit() {
        if (self::$jci_MachineAccessControlAddress) {
            return;
        }
        self::$jci_MachineAccessControlAddress = true;
    }

    public function initFields_MachineAccessControlAddress() {
        return $this;
    }
    public function jinit_MachineAccessControlAddress_0() {
        $this->jinit_Object_0();
        $this->initFields_MachineAccessControlAddress();
        return $this;
    }
    public function compareTo_1($componentInterface) {
        return true;
    }
    public function toString_0() {
        return \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
    }
}

\org\allbinary\logic\system\hardware\components\linux\MachineAccessControlAddress::jclinit();

