<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\system\hardware\components\linux;

class Cpu extends \java\lang\Object_ implements \org\allbinary\logic\system\hardware\components\interfaces\CpuInterface, \org\allbinary\logic\system\hardware\components\interfaces\HardwareComponentInterface {
    public $logUtil = null;
    public $commonStrings = null;
    public $CPUFILE = null;
    public $cpuHashMap = null;
    public static $jci_Cpu = false;

    public static function jclinit() {
        if (self::$jci_Cpu) {
            return;
        }
        self::$jci_Cpu = true;
    }

    public function initFields_Cpu() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->CPUFILE = '/proc/cpuinfo';
        return $this;
    }
    public function jinit_Cpu_1($filePath) {
        $this->jinit_Object_0();
        $this->initFields_Cpu();
        $this->init_1($filePath);
        return $this;
    }
    public function jinit_Cpu_0() {
        $this->jinit_Object_0();
        $this->initFields_Cpu();
        $this->init_1($this->CPUFILE);
        return $this;
    }
    public function init_1($filePath) {
        $lineNumberReader = null;
        try {
            $this->init_2($lineNumberReader, $filePath);
        } catch (\Throwable $jxN89123) {
            $jcN89123 = \JR::caught($jxN89123);
            if (($jcN89123 instanceof \java\lang\Exception)) {
                $e = $jcN89123;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->OS)) {
                $this->logUtil->put_4((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('Cpu Data: ')->append_1($this->toString_0())->toString_0(), $this, $this->commonStrings->CONSTRUCTOR, $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN89123;
            }
        }
    }
    public function init_2($lineNumberReader, $filePath) {
        try {
            $fileReader = (new \java\io\FileReader())->jinit_FileReader_1($filePath);
            $lineNumberReader = (new \java\io\LineNumberReader())->jinit_LineNumberReader_1($fileReader);
            $this->cpuHashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
            if (($lineNumberReader === null)) {
                $fileVector = \org\allbinary\logic\io\file\directory\SubDirectory::getInstance_0()->search_2($filePath, \org\allbinary\logic\io\file\AbFile::createAbFile_1(\org\allbinary\logic\io\file\FilePathData::getInstance_0()->PATH_START));
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->OS)) {
                    $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('Cpu File BasicArrayList Size: ')->appendint_1($fileVector->size_0())->toString_0(), $this, $this->commonStrings->CONSTRUCTOR);
                }
                if ((!$fileVector->isEmpty_0())) {
                    $file = $fileVector->get_1(0);
                    $lineNumberReader = (new \java\io\LineNumberReader())->jinit_LineNumberReader_1((new \java\io\FileReader())->jinit_FileReader_1($file->getPath_0()));
                }
            }
            if (($lineNumberReader !== null)) {
                $nextLine = $lineNumberReader->readLine_0();
                while (($nextLine !== null)) {
                    $index = \JS::indexOf_1($nextLine, 58);
                    if (($index >= 0)) {
                        $key = \JS::substring_2($nextLine, 0, $index);
                        $valueIndex = \JR::i32($index + 1);
                        $value = \JS::substring_2($nextLine, $valueIndex, \JS::length_0($nextLine));
                        if ((\JS::indexOf_1($key, \JV::toString_0(\org\allbinary\logic\system\hardware\components\linux\CpuInfo::$PROCESSOR)) >= 0)) {
                            $this->cpuHashMap->put_2(\org\allbinary\logic\system\hardware\components\linux\CpuInfo::$PROCESSOR, $value);
                        }
                        if ((\JS::indexOf_1($key, \JV::toString_0(\org\allbinary\logic\system\hardware\components\linux\CpuInfo::$VENDORID)) >= 0)) {
                            $this->cpuHashMap->put_2(\org\allbinary\logic\system\hardware\components\linux\CpuInfo::$VENDORID, $value);
                        }
                        if ((\JS::indexOf_1($key, \JV::toString_0(\org\allbinary\logic\system\hardware\components\linux\CpuInfo::$CPUFAMILY)) >= 0)) {
                            $this->cpuHashMap->put_2(\org\allbinary\logic\system\hardware\components\linux\CpuInfo::$CPUFAMILY, $value);
                        }
                        if ((\JS::indexOf_1($key, \JV::toString_0(\org\allbinary\logic\system\hardware\components\linux\CpuInfo::$MODEL)) >= 0)) {
                            $this->cpuHashMap->put_2(\org\allbinary\logic\system\hardware\components\linux\CpuInfo::$MODEL, $value);
                        }
                        if ((\JS::indexOf_1($key, \JV::toString_0(\org\allbinary\logic\system\hardware\components\linux\CpuInfo::$MODELNAME)) >= 0)) {
                            $this->cpuHashMap->put_2(\org\allbinary\logic\system\hardware\components\linux\CpuInfo::$MODELNAME, $value);
                        }
                        if ((\JS::indexOf_1($key, \JV::toString_0(\org\allbinary\logic\system\hardware\components\linux\CpuInfo::$STEPPING)) >= 0)) {
                            $this->cpuHashMap->put_2(\org\allbinary\logic\system\hardware\components\linux\CpuInfo::$STEPPING, $value);
                        }
                        if ((\JS::indexOf_1($key, \JV::toString_0(\org\allbinary\logic\system\hardware\components\linux\CpuInfo::$CPUMHZ)) >= 0)) {
                            $this->cpuHashMap->put_2(\org\allbinary\logic\system\hardware\components\linux\CpuInfo::$CPUMHZ, $value);
                        }
                        if ((\JS::indexOf_1($key, \JV::toString_0(\org\allbinary\logic\system\hardware\components\linux\CpuInfo::$CACHESIZE)) >= 0)) {
                            $this->cpuHashMap->put_2(\org\allbinary\logic\system\hardware\components\linux\CpuInfo::$CACHESIZE, $value);
                        }
                    }
                    $nextLine = $lineNumberReader->readLine_0();
                }
            }
        } finally {
            if (($lineNumberReader !== null)) {
                $lineNumberReader->close_0();
            }
        }
    }
    public function getProcessor_0() {
        return $this->cpuHashMap->get_1(\org\allbinary\logic\system\hardware\components\linux\CpuInfo::$PROCESSOR);
    }
    public function getVendorId_0() {
        return $this->cpuHashMap->get_1(\org\allbinary\logic\system\hardware\components\linux\CpuInfo::$VENDORID);
    }
    public function getCpuFamily_0() {
        return $this->cpuHashMap->get_1(\org\allbinary\logic\system\hardware\components\linux\CpuInfo::$CPUFAMILY);
    }
    public function getModel_0() {
        return $this->cpuHashMap->get_1(\org\allbinary\logic\system\hardware\components\linux\CpuInfo::$MODEL);
    }
    public function getModelName_0() {
        return $this->cpuHashMap->get_1(\org\allbinary\logic\system\hardware\components\linux\CpuInfo::$MODELNAME);
    }
    public function getStepping_0() {
        return $this->cpuHashMap->get_1(\org\allbinary\logic\system\hardware\components\linux\CpuInfo::$STEPPING);
    }
    public function getCpuSpeed_0() {
        return $this->cpuHashMap->get_1(\org\allbinary\logic\system\hardware\components\linux\CpuInfo::$CPUMHZ);
    }
    public function getCacheSize_0() {
        return $this->cpuHashMap->get_1(\org\allbinary\logic\system\hardware\components\linux\CpuInfo::$CACHESIZE);
    }
    public function compareTo_1_CpuInterface($cpuInterface) {
        return true;
    }
    public function compareTo_1_HardwareComponentInterface($componentInterface) {
        return true;
    }
    public function toString_0() {
        $commonLabels = \org\allbinary\string\CommonLabels::getInstance_0();
        $commonSeps = \org\allbinary\string\CommonSeps::getInstance_0();
        $stringMaker = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringMaker->append_1(\JV::toString_0(\org\allbinary\logic\system\hardware\components\linux\CpuInfo::$PROCESSOR))->append_1($commonLabels->COLON_SEP)->append_1($this->getProcessor_0());
        $stringMaker->append_1($commonSeps->NEW_LINE);
        $stringMaker->append_1(\JV::toString_0(\org\allbinary\logic\system\hardware\components\linux\CpuInfo::$VENDORID))->append_1($commonLabels->COLON_SEP)->append_1($this->getVendorId_0());
        $stringMaker->append_1($commonSeps->NEW_LINE);
        $stringMaker->append_1(\JV::toString_0(\org\allbinary\logic\system\hardware\components\linux\CpuInfo::$CPUFAMILY))->append_1($commonLabels->COLON_SEP)->append_1($this->getCpuFamily_0());
        $stringMaker->append_1($commonSeps->NEW_LINE);
        $stringMaker->append_1(\JV::toString_0(\org\allbinary\logic\system\hardware\components\linux\CpuInfo::$MODEL))->append_1($commonLabels->COLON_SEP)->append_1($this->getModel_0());
        $stringMaker->append_1($commonSeps->NEW_LINE);
        $stringMaker->append_1(\JV::toString_0(\org\allbinary\logic\system\hardware\components\linux\CpuInfo::$MODELNAME))->append_1($commonLabels->COLON_SEP)->append_1($this->getModelName_0());
        $stringMaker->append_1($commonSeps->NEW_LINE);
        $stringMaker->append_1(\JV::toString_0(\org\allbinary\logic\system\hardware\components\linux\CpuInfo::$STEPPING))->append_1($commonLabels->COLON_SEP)->append_1($this->getStepping_0());
        $stringMaker->append_1($commonSeps->NEW_LINE);
        $stringMaker->append_1(\JV::toString_0(\org\allbinary\logic\system\hardware\components\linux\CpuInfo::$CPUMHZ))->append_1($commonLabels->COLON_SEP)->append_1($this->getCpuSpeed_0());
        $stringMaker->append_1($commonSeps->NEW_LINE);
        $stringMaker->append_1(\JV::toString_0(\org\allbinary\logic\system\hardware\components\linux\CpuInfo::$CACHESIZE))->append_1($commonLabels->COLON_SEP)->append_1($this->getCacheSize_0());
        return $stringMaker->toString_0();
    }
    public function compareTo_1($a1) {
        if (\JR::isA($a1, 'CpuInterface')) {
            return $this->compareTo_1_CpuInterface($a1);
        }
        if (\JR::isA($a1, 'HardwareComponentInterface')) {
            return $this->compareTo_1_HardwareComponentInterface($a1);
        }
        return $this->compareTo_1_CpuInterface($a1);
    }
}

\org\allbinary\logic\system\hardware\components\linux\Cpu::jclinit();

