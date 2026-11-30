<?php
// Generated Code Do Not Modify
namespace org\allbinary\data\generator;

class UniqueIdGenerator extends \java\lang\Object_ implements \org\allbinary\data\generator\IdGeneratorInterface {
    public $logUtil = null;
    public $newFile = null;
    public $id = 0;
    public static $jci_UniqueIdGenerator = false;
    public static $EXT = '.unq';

    public static function jclinit() {
        if (self::$jci_UniqueIdGenerator) {
            return;
        }
        self::$jci_UniqueIdGenerator = true;
    }

    public function initFields_UniqueIdGenerator() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->id = 0;
        return $this;
    }
    public function jinit_UniqueIdGenerator_0() {
        $this->jinit_Object_0();
        $this->initFields_UniqueIdGenerator();
        return $this;
    }
    public function initialize_1($value) {
        try {
            $this->newFile->createNewFile_0();
            $idData = \org\allbinary\logic\io\DataOutputStreamFactory::getInstance_0()->getInstanceForAbFile_1($this->newFile);
            $idData->writeLong_1($value);
        } catch (\Throwable $jxN72761) {
            $jcN72761 = \JR::caught($jxN72761);
            if (($jcN72761 instanceof \java\lang\Exception)) {
                $e = $jcN72761;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->IDLOGGING)) {
                $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
                $this->logUtil->put_4($commonStrings->EXCEPTION, $this, 'initialize', $e);
            }
            } else {
                throw $jxN72761;
            }
        }
    }
    public function setFile_2($filePathName, $name) {
        $this->newFile = \org\allbinary\logic\io\file\AbFile::createAbFile_1($filePathName);
    }
    public function getNext_0() {
        $idData = null;
        $idOutData = null;
        try {
            $idFile = \org\allbinary\logic\io\AbFileInputStream::createFromAbFile_1($this->newFile);
            $idData = (new \org\allbinary\logic\io\AbDataInputStream())->jinit_AbDataInputStream_1($idFile);
            $this->id = $idData->readLong_0();
            $idOutFile = \org\allbinary\logic\io\AbFileOutputStream::createFromAbFile_1($this->newFile);
            $idOutData = (new \org\allbinary\logic\io\AbDataOutputStream())->jinit_AbDataOutputStream_1($idOutFile);
            $idOutData->writeLong_1(\JR::ladd($this->id, 1));
            $idLong = \JR::box('Long', $this->id);
            return \JN::toString_0($idLong);
        } catch (\Throwable $jxN73350) {
            $jcN73350 = \JR::caught($jxN73350);
            if (($jcN73350 instanceof \java\lang\Exception)) {
                $e = $jcN73350;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->IDLOGGING)) {
                $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
                $this->logUtil->put_4($commonStrings->EXCEPTION, $this, 'getNext', $e);
            }
            return 'Error';
            } else {
                throw $jxN73350;
            }
        } finally {
            \org\allbinary\logic\io\StreamUtil::getInstance_0()->close_1($idData);
            \org\allbinary\logic\io\StreamUtil::getInstance_0()->close_1($idOutData);
        }
    }
}

\org\allbinary\data\generator\UniqueIdGenerator::jclinit();

