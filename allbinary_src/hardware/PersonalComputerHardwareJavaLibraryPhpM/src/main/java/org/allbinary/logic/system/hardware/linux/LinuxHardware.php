<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\system\hardware\linux;

class LinuxHardware extends \java\lang\Object_ implements \org\allbinary\logic\system\hardware\HardwareInterface {
    public $logUtil = null;
    public $commonStrings = null;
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
    public static $jci_LinuxHardware = false;
    public static $PCIFILE = '/proc/pci';

    public static function jclinit() {
        if (self::$jci_LinuxHardware) {
            return;
        }
        self::$jci_LinuxHardware = true;
    }

    public function initFields_LinuxHardware() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->NAME = 'Linux Hardware Profile';
        $this->MINHARDWARE = 5;
        return $this;
    }
    public function jinit_LinuxHardware_1($path) {
        $this->jinit_Object_0();
        $this->initFields_LinuxHardware();
        $this->init_1($path);
        return $this;
    }
    public function jinit_LinuxHardware_0() {
        $this->jinit_Object_0();
        $this->initFields_LinuxHardware();
        $this->init_1(self::$PCIFILE);
        if (($this->componentInterfaceVector->size_0() < $this->MINHARDWARE)) {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Not Enough Data For A Valid License On Linux'));
        }
        $cpu = (new \org\allbinary\logic\system\hardware\components\linux\Cpu())->jinit_Cpu_0();
        if (($cpu !== null)) {
            $this->cpuInterfaceVector->add_1($cpu);
            $this->componentInterfaceVector->add_1($cpu);
        }
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->OS)) {
            $this->logUtil->putF_3(('Hardware Data: ' . \JR::s($this->toString_0())), $this, $this->commonStrings->CONSTRUCTOR);
        }
        return $this;
    }
    public function init_1($filePath) {
        $lineNumberReader = null;
        try {
            $this->init_2($lineNumberReader, $filePath);
        } catch (\Throwable $jxN91017) {
            $jcN91017 = \JR::caught($jxN91017);
            if (($jcN91017 instanceof \java\lang\Exception)) {
                $e = $jcN91017;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->OS)) {
                $this->logUtil->put_4(('Hardware Data: ' . \JR::s($this->toString_0())), $this, $this->commonStrings->CONSTRUCTOR, $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN91017;
            }
        }
    }
    public function init_2($lineNumberReader, $filePath) {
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
            $pciFile = (new \java\io\FileReader())->jinit_FileReader_1($filePath);
            $lineNumberReader = (new \java\io\LineNumberReader())->jinit_LineNumberReader_1($pciFile);
            if (($lineNumberReader === null)) {
                $fileVector = \org\allbinary\logic\io\file\directory\SubDirectory::getInstance_0()->search_2($filePath, \org\allbinary\logic\io\file\AbFile::createAbFile_1(\org\allbinary\logic\io\file\FilePathData::getInstance_0()->PATH_START));
                if ((!$fileVector->isEmpty_0())) {
                    $file = $fileVector->get_1(0);
                    $lineNumberReader = (new \java\io\LineNumberReader())->jinit_LineNumberReader_1((new \java\io\FileReader())->jinit_FileReader_1($file->getPath_0()));
                }
                if (($lineNumberReader === null)) {
                    throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('No Linux File Data'));
                }
            }
            if (($lineNumberReader !== null)) {
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->OS)) {
                    $this->logUtil->putF_3('PCI File Found', $this, $this->commonStrings->CONSTRUCTOR);
                }
                $nextLine = $lineNumberReader->readLine_0();
                while (($nextLine !== null)) {
                    if ($this->isNextHardware_1($nextLine)) {
                        break;
                    }
                    $nextLine = $lineNumberReader->readLine_0();
                }
                while ($this->isNextHardware_1($nextLine)) {
                    $componentData = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
                    if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->OS)) {
                        $this->logUtil->putF_3(('Found Hardware Device: ' . ($this->componentInterfaceVector->size_0())), $this, $this->commonStrings->CONSTRUCTOR);
                    }
                    $componentData->append_1($nextLine);
                    $componentData->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->NEW_LINE);
                    $nextLine = $lineNumberReader->readLine_0();
                    $componentType = \org\allbinary\logic\system\hardware\linux\PCComponentFactory::getInstance_0()->getComponentType_1($nextLine);
                    while (true) {
                        $componentData->append_1($nextLine);
                        $componentData->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->NEW_LINE);
                        $nextLine = $lineNumberReader->readLine_0();
                        if ((($nextLine === null) || $this->isNextHardware_1($nextLine))) {
                            break;
                        }
                    }
                    $componentInterface = \org\allbinary\logic\system\hardware\linux\PCComponentFactory::getInstance_0()->getInstance_2($componentType, $componentData->toString_0());
                    if (($componentInterface !== null)) {
                        $this->componentInterfaceVector->add_1($componentInterface);
                    }
                }
            } else {
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->OS)) {
                    $this->logUtil->putF_3('Could not load PCI File', $this, $this->commonStrings->CONSTRUCTOR);
                }
            }
            $lineNumberReader->close_0();
        } finally {
            if (($lineNumberReader !== null)) {
                $lineNumberReader->close_0();
            }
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
            $hardwareBuffer->append_1('Component ');
            $hardwareBuffer->appendint_1($index);
            $hardwareBuffer->append_1(": \n");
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
    public function isNextHardware_1($nextLine) {
        if (($nextLine !== null)) {
            $index = \JS::indexOf_1($nextLine, 'Bus');
            if ((($index >= 0) && ($index < 4))) {
                return true;
            }
        }
        return false;
    }
}

\org\allbinary\logic\system\hardware\linux\LinuxHardware::jclinit();

