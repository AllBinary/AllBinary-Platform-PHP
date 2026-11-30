<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\system\hardware\windows;

class WindowsHardware extends \java\lang\Object_ implements \org\allbinary\logic\system\hardware\HardwareInterface {
    public $componentInterfaceVector = null;
    public $videoInterfaceVector = null;
    public $hardDriveControllerInterfaceVector = null;
    public $cpuInterfaceVector = null;
    public $usbInterfaceVector = null;
    public $ethernetInterfaceVector = null;
    public $multimediaInterfaceVector = null;
    public $fireWireInterfaceVector = null;
    public $bridgeInterfaceVector = null;
    public $hardDriveInterfaceVector = null;
    public $macInterfaceVector = null;
    public $monitorInterfaceVector = null;
    public $NAME = null;
    public $MINHARDWARE = 0;
    public $componentFactory = null;
    public static $jci_WindowsHardware = false;

    public static function jclinit() {
        if (self::$jci_WindowsHardware) {
            return;
        }
        self::$jci_WindowsHardware = true;
    }

    public function initFields_WindowsHardware() {
        $this->NAME = 'Windows Hardware Profile';
        $this->MINHARDWARE = 0;
        $this->componentFactory = \org\allbinary\logic\system\hardware\components\ComponentFactory::getInstance_0();
        return $this;
    }
    public function jinit_WindowsHardware_0() {
        $this->jinit_Object_0();
        $this->initFields_WindowsHardware();
        try {
            $this->componentInterfaceVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
            $this->videoInterfaceVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
            $this->hardDriveControllerInterfaceVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
            $this->cpuInterfaceVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
            $this->usbInterfaceVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
            $this->ethernetInterfaceVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
            $this->multimediaInterfaceVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
            $this->fireWireInterfaceVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
            $this->bridgeInterfaceVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
            $this->hardDriveInterfaceVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
            $this->macInterfaceVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
            $this->monitorInterfaceVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
            if (($this->componentInterfaceVector->size_0() < $this->MINHARDWARE)) {
                throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Not Enough Data For A Valid License On Windows'));
            }
        } catch (\Throwable $jxN69594) {
            $jcN69594 = \JR::caught($jxN69594);
            if (($jcN69594 instanceof \java\lang\Exception)) {
                $e = $jcN69594;
            throw \JR::t($e);
            } else {
                throw $jxN69594;
            }
        }
        return $this;
    }
    public function getComponentType_1($component) {
        if ((\JS::indexOf_1($component, \JV::toString_0($this->componentFactory->ETHERNET)) >= 0)) {
            return \JV::toString_0($this->componentFactory->ETHERNET);
        } else if ((\JS::indexOf_1($component, \JV::toString_0($this->componentFactory->BRIDGE)) >= 0)) {
            return \JV::toString_0($this->componentFactory->BRIDGE);
        } else if ((\JS::indexOf_1($component, \JV::toString_0($this->componentFactory->IDE)) >= 0)) {
            return \JV::toString_0($this->componentFactory->IDE);
        } else if ((\JS::indexOf_1($component, \JV::toString_0($this->componentFactory->MULTIMEDIA)) >= 0)) {
            return \JV::toString_0($this->componentFactory->MULTIMEDIA);
        } else if ((\JS::indexOf_1($component, \JV::toString_0($this->componentFactory->SCSI)) >= 0)) {
            return \JV::toString_0($this->componentFactory->SCSI);
        } else if ((\JS::indexOf_1($component, \JV::toString_0($this->componentFactory->USB)) >= 0)) {
            return \JV::toString_0($this->componentFactory->USB);
        } else if ((\JS::indexOf_1($component, \JV::toString_0($this->componentFactory->VGA)) >= 0)) {
            return \JV::toString_0($this->componentFactory->VGA);
        } else {
            return null;
        }
    }
    public function getMultimedia_1($index) {
        return $this->multimediaInterfaceVector->get_1($index);
    }
    public function getBridge_1($index) {
        return $this->bridgeInterfaceVector->get_1($index);
    }
    public function getCpu_1($index) {
        return $this->cpuInterfaceVector->get_1($index);
    }
    public function getEthernet_1($index) {
        return $this->ethernetInterfaceVector->get_1($index);
    }
    public function getFireWire_1($index) {
        return $this->fireWireInterfaceVector->get_1($index);
    }
    public function getHardDriveController_1($index) {
        return $this->hardDriveControllerInterfaceVector->get_1($index);
    }
    public function getHardDrive_1($index) {
        return $this->hardDriveInterfaceVector->get_1($index);
    }
    public function getMachineAccessControlAddress_1($index) {
        return $this->macInterfaceVector->get_1($index);
    }
    public function getMonitor_1($index) {
        return $this->monitorInterfaceVector->get_1($index);
    }
    public function getUsb_1($index) {
        return $this->usbInterfaceVector->get_1($index);
    }
    public function getVideo_1($index) {
        return $this->videoInterfaceVector->get_1($index);
    }
    public function getComponent_1($index) {
        return $this->componentInterfaceVector->get_1($index);
    }
    public function toString_0() {
        $hardwareBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $size = $this->componentInterfaceVector->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $componentInterface = $this->componentInterfaceVector->get_1($index);
            $hardwareBuffer->append_1($componentInterface->toString_0());
            $hardwareBuffer->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->NEW_LINE);
        }
        return $hardwareBuffer->toString_0();
    }
    public function compareTo_1($hardwareInterface) {
        return true;
    }
    public function difference_1($hardwareInterface) {
        return \org\allbinary\logic\StdUtil::getInstance_0()->NULL_TABLE;
    }
}

\org\allbinary\logic\system\hardware\windows\WindowsHardware::jclinit();

