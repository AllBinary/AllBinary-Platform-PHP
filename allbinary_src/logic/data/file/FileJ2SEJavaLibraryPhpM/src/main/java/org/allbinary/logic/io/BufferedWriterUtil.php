<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\io;

class BufferedWriterUtil extends \java\lang\Object_ {
    public $logUtil = null;
    public $commonStrings = null;
    public $commonLabels = null;
    public $REMOVING_OLD = null;
    public static $jci_BufferedWriterUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_BufferedWriterUtil) {
            return;
        }
        self::$jci_BufferedWriterUtil = true;
        self::$instance = (new \org\allbinary\logic\io\BufferedWriterUtil())->jinit_BufferedWriterUtil_0();
    }

    public function initFields_BufferedWriterUtil() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->commonLabels = \org\allbinary\string\CommonLabels::getInstance_0();
        $this->REMOVING_OLD = 'Remove old for overwriting: ';
        return $this;
    }

    public function jinit_BufferedWriterUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_BufferedWriterUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function overwrite_2_String_String($path, $data) {
        $abFile = \org\allbinary\logic\io\file\AbFile::createAbFile_1($path);
        if ($abFile->exists_0()) {
            $this->logUtil->putF_3((\JR::s($this->REMOVING_OLD) . \JR::s($path)), $this, $this->commonStrings->CREATE);
            $abFile->delete_0();
        } else {
            $name = \org\allbinary\logic\io\path\AbPathData::getInstance_0()->removeNameFromPath_1($path);
            $abFileDirectory = \org\allbinary\logic\io\file\AbFile::createAbFile_1($name);
            if ($abFileDirectory->exists_0()) {
            } else {
                $stringBuilder = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
                $this->logUtil->putF_3($stringBuilder->append_1($this->commonStrings->CREATE)->append_1($this->commonLabels->COLON_SEP)->append_1($name)->toString_0(), $this, $this->commonStrings->CREATE);
                $result = $abFileDirectory->mkdirs_0();
                $stringBuilder->delete_2(0, $stringBuilder->length_0());
                $this->logUtil->putF_3($stringBuilder->append_1($this->commonLabels->RESULT_)->appendboolean_1($result)->toString_0(), $this, $this->commonStrings->CREATE);
            }
        }
        $this->write_2($abFile, $data);
    }
    public function overwrite_2_AbFile_String($abFile, $data) {
        if ($abFile->exists_0()) {
            $this->logUtil->putF_3((\JR::s($this->REMOVING_OLD) . \JR::s($abFile->getPath_0())), $this, $this->commonStrings->CREATE);
            $abFile->delete_0();
        } else {
            $name = \org\allbinary\logic\io\path\AbPathData::getInstance_0()->removeNameFromPath_1($abFile->getAbsolutePath_0());
            $abFileDirectory = \org\allbinary\logic\io\file\AbFile::createAbFile_1($name);
            if ($abFileDirectory->exists_0()) {
            } else {
                $stringBuilder = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
                $this->logUtil->putF_3($stringBuilder->append_1($this->commonStrings->CREATE)->append_1($this->commonLabels->COLON_SEP)->append_1($name)->toString_0(), $this, $this->commonStrings->CREATE);
                $result = $abFileDirectory->mkdirs_0();
                $stringBuilder->delete_2(0, $stringBuilder->length_0());
                $this->logUtil->putF_3($stringBuilder->append_1($this->commonLabels->RESULT_)->appendboolean_1($result)->toString_0(), $this, $this->commonStrings->CREATE);
            }
        }
        $this->write_2($abFile, $data);
    }
    public function write_2($abFile, $data) {
        $fileOut = (new \java\io\BufferedWriter())->jinit_BufferedWriter_1((new \java\io\FileWriter())->jinit_FileWriter_1(\org\allbinary\logic\io\file\AbFileNativeUtil::get_1($abFile)));
        $fileOut->write_3($data, 0, \JS::length_0($data));
        $fileOut->newLine_0();
        $fileOut->flush_0();
    }
    public function overwrite_2($a1, $a2) {
        if (\JR::isStr($a1) && \JR::isStr($a2)) {
            return $this->overwrite_2_String_String($a1, $a2);
        }
        if (\JR::isA($a1, 'AbFile') && \JR::isStr($a2)) {
            return $this->overwrite_2_AbFile_String($a1, $a2);
        }
        return $this->overwrite_2_String_String($a1, $a2);
    }
}

\org\allbinary\logic\io\BufferedWriterUtil::jclinit();

