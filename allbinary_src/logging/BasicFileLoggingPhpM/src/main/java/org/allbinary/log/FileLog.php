<?php
// Generated Code Do Not Modify
namespace org\allbinary\log;

class FileLog extends \java\lang\Object_ {
    public static $jci_FileLog = false;
    public static $stringUtil = null;
    public static $logLength = 33000000;
    public static $logPath = "g:\\log\\";
    public static $extension = null;
    public static $fileName = null;
    public static $backupFileName = null;
    public static $ORG_ALLBINARY = 'org.allbinary: ';
    public static $firstTime = true;
    public static $logFile = null;
    public static $logFileBak = null;
    public static $fileOut = null;
    public static $backupIndex = 0;

    public static function jclinit() {
        if (self::$jci_FileLog) {
            return;
        }
        self::$jci_FileLog = true;
        self::$stringUtil = \org\allbinary\logic\string\StringUtil::getInstance_0();
        self::$extension = \JR::newString('dat');
        self::$fileName = \JR::newString(('log.' . \JR::s(self::$extension)));
        self::$backupFileName = \JS::concat_1(self::$fileName, '.bak');
        self::$logFile = (new \java\io\File())->jinit_File_2(self::$logPath, self::$fileName);
    }

    public function initFields_FileLog() {
        return $this;
    }
    public function jinit_FileLog_0() {
        $this->jinit_Object_0();
        $this->initFields_FileLog();
        return $this;
    }
    public static function createLogFile_0() {
        try {
            self::$logFile = (new \java\io\File())->jinit_File_2(self::$logPath, self::$fileName);
            if ((!self::$firstTime)) {
                self::$fileOut = (new \java\io\BufferedWriter())->jinit_BufferedWriter_1((new \java\io\FileWriter())->jinit_FileWriter_1(self::$logFile));
            } else {
                self::$firstTime = false;
                $raFile = (new \java\io\RandomAccessFile())->jinit_RandomAccessFile_2(self::$logFile, 'rw');
                $raFile->seek_1($raFile->length_0());
                self::$fileOut = (new \java\io\BufferedWriter())->jinit_BufferedWriter_1((new \java\io\FileWriter())->jinit_FileWriter_1($raFile->getFD_0()));
            }
            $canWrite = self::$logFile->canWrite_0();
            return $canWrite;
        } catch (\Throwable $jxN68468) {
            $jcN68468 = \JR::caught($jxN68468);
            if (($jcN68468 instanceof \java\lang\Exception)) {
                $e = $jcN68468;
            \java\lang\System::$out->println_1(('Error Creating Log: ' . \JR::str($e)));
            return false;
            } else {
                throw $jxN68468;
            }
        }
    }
    public static function createLogFileBackup_0() {
        try {
            $stringMaker = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            self::$logFileBak = (new \java\io\File())->jinit_File_2(self::$logPath, $stringMaker->append_1(self::$backupFileName)->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->PERIOD)->appendint_1(self::$backupIndex)->toString_0());
            while (self::$logFileBak->isFile_0()) {
                self::$backupIndex = \JR::i32(self::$backupIndex + 1);
                $stringMaker->delete_2(0, $stringMaker->length_0());
                self::$logFileBak = (new \java\io\File())->jinit_File_2(self::$logPath, $stringMaker->append_1(self::$backupFileName)->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->PERIOD)->appendint_1(self::$backupIndex)->toString_0());
            }
            $line = '';
            $tmpOut = (new \java\io\BufferedWriter())->jinit_BufferedWriter_1((new \java\io\FileWriter())->jinit_FileWriter_1(self::$logFileBak));
            $tmpIn = (new \java\io\BufferedReader())->jinit_BufferedReader_1((new \java\io\FileReader())->jinit_FileReader_1(self::$logFile));
            while ($tmpIn->ready_0()) {
                $line = $tmpIn->readLine_0();
                $tmpOut->write_3($line, 0, \JS::length_0($line));
                $tmpOut->newLine_0();
            }
            $tmpOut->flush_0();
            $tmpOut->close_0();
            $tmpIn->close_0();
            self::$logFile->delete_0();
            return true;
        } catch (\Throwable $jxN69011) {
            $jcN69011 = \JR::caught($jxN69011);
            if (($jcN69011 instanceof \java\lang\Exception)) {
                $e = $jcN69011;
            \java\lang\System::$out->println_1(('Error Creating Backup: ' . \JR::str($e)));
            return false;
            } else {
                throw $jxN69011;
            }
        }
    }
    public static function put_3_String_Any_String($specialMessage, $anyType, $functionName) {
        return \org\allbinary\log\FileLog::put_4($specialMessage, $anyType, $functionName, null);
    }
    public static function put_4_String_Any_String_Throwable($specialMessage, $anyType, $functionName, $exception) {
        try {
            if ((self::$firstTime == true)) {
                \org\allbinary\log\FileLog::createLogFileBackup_0();
                if ((self::createLogFile_0() == false)) {
                    return \JR::newString('Log File Creation Error');
                }
            }
            $length = \JV::length_0(self::$logFile);
            if (($length > self::$logLength)) {
                if (((!(self::createLogFileBackup_0())) || (self::createLogFile_0() == false))) {
                    return \JR::newString('Couldn\'t Create a Backup file');
                }
            }
            $className = \JR::newString(self::$stringUtil->NULL_STRING);
            if (($functionName === null)) {
                $functionName = \JR::newString(self::$stringUtil->NULL_STRING);
            }
            if (($specialMessage === null)) {
                $specialMessage = \JR::newString(self::$stringUtil->NULL_STRING);
            }
            if ((\JR::getClass($anyType)->getName_0() !== null)) {
                $className = \JR::newString(\JR::getClass($anyType)->getName_0());
            }
            $message = \org\allbinary\logic\communication\log\LogFormatUtil::getInstance_0()->get_4($className, $functionName, $specialMessage, $exception);
            self::$fileOut->write_3($message, 0, \JS::length_0($message));
            self::$fileOut->newLine_0();
            self::$fileOut->flush_0();
            return \JR::newString((\JR::s(self::$ORG_ALLBINARY) . \JR::s($message)));
        } catch (\Throwable $jxN70118) {
            $jcN70118 = \JR::caught($jxN70118);
            if (($jcN70118 instanceof \java\lang\Exception)) {
                $e = $jcN70118;
            return \JR::newString(('Error: ' . \JR::str($e)));
            } else {
                throw $jxN70118;
            }
        }
    }
    public static function put_3_String_String_String($specialMessage, $className, $functionName) {
        return \org\allbinary\log\FileLog::put_4($specialMessage, $className, $functionName, null);
    }
    public static function put_4_String_String_String_Exception($specialMessage, $className, $functionName, $exception) {
        try {
            if ((self::$firstTime == true)) {
                \org\allbinary\log\FileLog::createLogFileBackup_0();
                if ((self::createLogFile_0() == false)) {
                    return \JR::newString('Log File Creation Error');
                }
            }
            $length = \JV::length_0(self::$logFile);
            if (($length > self::$logLength)) {
                if (((!(self::createLogFileBackup_0())) || (self::createLogFile_0() == false))) {
                    return \JR::newString('Couldn\'t Create a Backup file');
                }
            }
            if (($functionName === null)) {
                $functionName = \JR::newString(self::$stringUtil->NULL_STRING);
            }
            if (($specialMessage === null)) {
                $specialMessage = \JR::newString(self::$stringUtil->NULL_STRING);
            }
            $message = \org\allbinary\logic\communication\log\LogFormatUtil::getInstance_0()->get_4($className, $functionName, $specialMessage, $exception);
            self::$fileOut->write_3($message, 0, \JS::length_0($message));
            self::$fileOut->newLine_0();
            self::$fileOut->flush_0();
            return \JR::newString((\JR::s(self::$ORG_ALLBINARY) . \JR::s($message)));
        } catch (\Throwable $jxN71295) {
            $jcN71295 = \JR::caught($jxN71295);
            if (($jcN71295 instanceof \java\lang\Exception)) {
                $e = $jcN71295;
            return \JR::newString(('Error: ' . \JR::str($e)));
            } else {
                throw $jxN71295;
            }
        }
    }
    public static function getFilePath_0() {
        return (\JR::s(self::$logPath) . \JR::s(self::$fileName));
    }
    public static function put_3($a1, $a2, $a3) {
        if (\JR::isStr($a1) && \JR::isStr($a2) && \JR::isStr($a3)) {
            return self::put_3_String_String_String($a1, $a2, $a3);
        }
        if (\JR::isStr($a1) && \JR::isStr($a3)) {
            return self::put_3_String_Any_String($a1, $a2, $a3);
        }
        return self::put_3_String_String_String($a1, $a2, $a3);
    }
    public static function put_4($a1, $a2, $a3, $a4) {
        if (\JR::isStr($a1) && \JR::isStr($a2) && \JR::isStr($a3) && \JR::isA($a4, 'Exception')) {
            return self::put_4_String_String_String_Exception($a1, $a2, $a3, $a4);
        }
        if (\JR::isStr($a1) && \JR::isStr($a3) && \JR::isA($a4, 'Throwable')) {
            return self::put_4_String_Any_String_Throwable($a1, $a2, $a3, $a4);
        }
        return self::put_4_String_String_String_Exception($a1, $a2, $a3, $a4);
    }
}

\org\allbinary\log\FileLog::jclinit();

