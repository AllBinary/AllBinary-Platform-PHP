<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\sql;

class AbSqlTableUtil extends \java\lang\Object_ {
    public $logUtil = null;
    public $EXTENSION = null;
    public $END = null;
    public $SAVING_BACKUP_PATH = null;
    public $FILE_LABEL = null;
    public $METHOD_RESTORE_TABLE = null;
    public $METHOD_BACKUP_TABLE = null;
    public $METHOD_BACKUP_FILE = null;
    public $METHOD_GET_OUTPUT_STREAM = null;
    public $TABLE_CREATION_SUCCESS = null;
    public $DROPPED_SUCCESS = null;
    public $SAVING = null;
    public $APPENDING = null;
    public $TABLE_LABEL = null;
    public $BACKUP_SUCCESS = null;
    public $ERROR_CREATING = null;
    public $TOTAL_LABEL = null;
    public $SECTION_LABEL = null;
    public $DASH = null;
    public $PORTION_RESTORED = null;
    public $specialCharArray = null;
    public $NEW_LINE = null;
    public $stringUtil = null;
    public $commonStrings = null;
    public $commonSeps = null;
    public $sqlStrings = null;
    public static $jci_AbSqlTableUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_AbSqlTableUtil) {
            return;
        }
        self::$jci_AbSqlTableUtil = true;
        self::$instance = (new \org\allbinary\logic\communication\sql\AbSqlTableUtil())->jinit_AbSqlTableUtil_0();
    }

    public function initFields_AbSqlTableUtil() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->EXTENSION = '.adb';
        $this->END = "')\n";
        $this->SAVING_BACKUP_PATH = 'Saving Backup: Path: ';
        $this->FILE_LABEL = ' File: ';
        $this->METHOD_RESTORE_TABLE = 'restoreTable()';
        $this->METHOD_BACKUP_TABLE = 'backupTable()';
        $this->METHOD_BACKUP_FILE = 'backupFile()';
        $this->METHOD_GET_OUTPUT_STREAM = 'getOutputStream()';
        $this->TABLE_CREATION_SUCCESS = 'Table Creation Successful: ';
        $this->DROPPED_SUCCESS = ' Dropped Successfully';
        $this->SAVING = 'Saving: ';
        $this->APPENDING = 'Appending: ';
        $this->TABLE_LABEL = 'Table: ';
        $this->BACKUP_SUCCESS = ' Backup Success';
        $this->ERROR_CREATING = 'Error Creating: ';
        $this->TOTAL_LABEL = ' Total: ';
        $this->SECTION_LABEL = ' Section: ';
        $this->DASH = ' - ';
        $this->PORTION_RESTORED = ' Portion Restored';
        $this->specialCharArray = \JR::arr([10, 12, 13]);
        $this->NEW_LINE = "\\n";
        $this->stringUtil = \org\allbinary\logic\string\StringUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->commonSeps = \org\allbinary\string\CommonSeps::getInstance_0();
        $this->sqlStrings = \org\allbinary\logic\communication\sql\SqlStrings::getInstance_0();
        return $this;
    }

    public function jinit_AbSqlTableUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_AbSqlTableUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function getOutputStream_2($backupPath, $tableName) {
        try {
            $fileName = (\JR::s($tableName) . \JR::s($this->EXTENSION));
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->putF_3((\JR::s($this->SAVING) . \JR::s($tableName)), $this, $this->METHOD_GET_OUTPUT_STREAM);
            }
            $backupFilePath = (new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2($backupPath, $fileName);
            $backupFile = \org\allbinary\logic\io\file\AbFile::createAbFile_1($backupFilePath);
            if ($backupFile->exists_0()) {
                $this->backupFile_3($backupFilePath, $backupPath, $tableName);
                $backupFile->delete_0();
            }
            $backupFile->createNewFile_0();
            $outputStream = (new \org\allbinary\logic\io\AbFileOutputStream())->jinit_AbFileOutputStream_1($backupFile);
            return $outputStream;
        } catch (\Throwable $jxN75108) {
            $jcN75108 = \JR::caught($jxN75108);
            if (($jcN75108 instanceof \java\lang\Exception)) {
                $e = $jcN75108;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGINGERROR)) {
                $this->logUtil->put_4('Create File', $this, $this->METHOD_GET_OUTPUT_STREAM, $e);
            }
            return null;
            } else {
                throw $jxN75108;
            }
        }
    }
    public function backupFile_3($path, $backupPath, $tableName) {
        try {
            $calendar = \java\util\Calendar::getInstance_0();
            $timeLong = \JR::box('Long', $calendar->getTimeInMillis_0());
            $time = \JN::toString_0($timeLong);
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $fileName = (\JR::s($tableName) . \JR::s($this->EXTENSION));
            $stringBuffer->append_1($backupPath);
            $stringBuffer->append_1(\org\allbinary\logic\io\path\AbPathData::getInstance_0()->SEPARATOR);
            $stringBuffer->append_1($time);
            $backupAbPath = (new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_1($stringBuffer->toString_0());
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $stringBuffer->delete_2(0, $stringBuffer->length_0());
                $stringBuffer->append_1($this->SAVING_BACKUP_PATH);
                $stringBuffer->append_1($backupAbPath->toFileSystemString_0());
                $stringBuffer->append_1($this->FILE_LABEL);
                $stringBuffer->append_1($fileName);
                $this->logUtil->putF_3($stringBuffer->toString_0(), $this, $this->METHOD_BACKUP_FILE);
            }
            \org\allbinary\logic\io\file\directory\Directory::create_1($backupAbPath);
            $backupFileBak = \org\allbinary\logic\io\file\AbFile::createAbFile_1($backupAbPath->toFileSystemString_0());
            $backupFileBak->createNewFile_0();
            \org\allbinary\logic\io\file\FileUtil::getInstance_0()->copy_2($path, $backupAbPath);
            return true;
        } catch (\Throwable $jxN75803) {
            $jcN75803 = \JR::caught($jxN75803);
            if (($jcN75803 instanceof \java\lang\Exception)) {
                $e = $jcN75803;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGINGERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->METHOD_BACKUP_FILE, $e);
            }
            return false;
            } else {
                throw $jxN75803;
            }
        }
    }
    public function convertNewLines_1($value) {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $index = 0;
        $lastIndex = 0;
        while (($index < \JS::length_0($value))) {
            $index = \JS::indexOf_2($value, $this->specialCharArray[0], $lastIndex);
            if (($index != -1)) {
                $nextLine = \JS::substring_2($value, $lastIndex, \JR::i32($index - 1));
                $stringBuffer->append_1($nextLine);
                $stringBuffer->append_1($this->NEW_LINE);
                $lastIndex = \JR::i32($index + 1);
            } else {
                break;
            }
        }
        if (($lastIndex < \JS::length_0($value))) {
            $stringBuffer->append_1(\JS::substring_2($value, $lastIndex, \JS::length_0($value)));
        }
        return $stringBuffer->toString_0();
    }
    public function backupTable_1($abSqlTable) {
        $tableName = $abSqlTable->getTableName_0();
        try {
            $count = 0;
            $sqlStatement = (\JR::s($this->sqlStrings->SELECT_ALL_FROM) . \JR::s($tableName));
            $path = (\JR::s(\org\allbinary\globals\URLGLOBALS::getMainPath_0()) . \JR::s(\org\allbinary\globals\PATH_GLOBALS::getInstance_0()->BACKUP_PATH));
            if ((!\org\allbinary\logic\io\file\directory\Directory::create_1((new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_1($path)))) {
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                    $this->logUtil->putF_3((\JR::s($this->ERROR_CREATING) . \JR::s($path)), $this, $this->METHOD_BACKUP_TABLE);
                }
            }
            $rset = $abSqlTable->executeSQLStatement_1($sqlStatement);
            $rsmd = $rset->getMetaData_0();
            $colNum = $rsmd->getColumnCount_0();
            $QUERY_START = \JV::toString_0((new \java\lang\StringBuilder())->jinit_StringBuilder_0()->append_1($this->sqlStrings->INSERT_INTO)->append_1($tableName)->append_1($this->sqlStrings->VALUES));
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $outputStream = $this->getOutputStream_2($path, $tableName);
            while ($rset->next_0()) {
                $stringBuffer->delete_2(0, $stringBuffer->length_0());
                $stringBuffer->append_1($QUERY_START);
                $i = 1;
                for (; ($i < $colNum); $i = \JR::i32($i + 1)) {
                    $value = $rset->getString_1($i);
                    $stringBuffer->append_1($this->convertNewLines_1($value));
                    $stringBuffer->append_1($this->sqlStrings->SINGLE_QUOTE_COMMA_SEP);
                }
                $stringBuffer->append_1($rset->getString_1($colNum));
                $stringBuffer->append_1($this->END);
                $sqlStatementLine = $stringBuffer->toString_0();
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                    $this->logUtil->putF_3((\JR::s($this->APPENDING) . \JR::s($sqlStatementLine)), $this, $this->METHOD_BACKUP_TABLE);
                }
                $outputStream->write_1(\JS::getBytes_0($sqlStatementLine));
            }
            \org\allbinary\logic\io\StreamUtil::getInstance_0()->close_1($outputStream);
            return ((\JR::s($this->TABLE_LABEL) . \JR::s($tableName)) . \JR::s($this->BACKUP_SUCCESS));
        } catch (\Throwable $jxN77583) {
            $jcN77583 = \JR::caught($jxN77583);
            if (($jcN77583 instanceof \java\lang\Exception)) {
                $e = $jcN77583;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGINGERROR)) {
                $this->logUtil->put_4("Backup Table Failed\nSQL Statement", $this, $this->METHOD_BACKUP_TABLE, $e);
            }
            return ((\JR::s($this->TABLE_LABEL) . \JR::s($tableName)) . ' Backup Failed');
            } else {
                throw $jxN77583;
            }
        }
    }
    public function restoreTable_2($abSqlTable, $portion) {
        $tableName = $abSqlTable->getTableName_0();
        try {
            $path = (\JR::s(\org\allbinary\globals\URLGLOBALS::getMainPath_0()) . \JR::s(\org\allbinary\globals\PATH_GLOBALS::getInstance_0()->BACKUP_PATH));
            $current = \JV::intValue_0($portion->getCurrent_0());
            if (($current == 0)) {
                if (\org\allbinary\logic\io\file\directory\Directory::create_1((new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_1($path))) {
                    if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                        $this->logUtil->putF_3((\JR::s($this->ERROR_CREATING) . \JR::s($path)), $this, $this->METHOD_RESTORE_TABLE);
                    }
                }
            }
            $backupFile = \org\allbinary\logic\io\file\AbFile::createAbFile_2($path, (\JR::s($tableName) . \JR::s($this->EXTENSION)));
            $bufferedLineReader = (new \org\allbinary\logic\io\BufferedLineReader())->jinit_BufferedLineReader_1($backupFile);
            $size = $bufferedLineReader->getSize_0();
            $section = \JR::ladd(\JR::ldiv($size, \JV::intValue_0($portion->getTotal_0())), 1);
            $start = \JR::lmul($section, $current);
            $end = \JR::ladd($start, $section);
            if (($end > $size)) {
                $end = $size;
            }
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $stringBuffer->append_1($this->TOTAL_LABEL);
            $stringBuffer->append_1($size);
            $stringBuffer->append_1($this->SECTION_LABEL);
            $stringBuffer->append_1($start);
            $stringBuffer->append_1($this->DASH);
            $stringBuffer->append_1($end);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->putF_3($stringBuffer->toString_0(), $this, $this->METHOD_RESTORE_TABLE);
            }
            $bufferedLineReader->readUpToLines_1($start);
            $line = $this->stringUtil->EMPTY_STRING;
            while ((($bufferedLineReader->getCurrent_0() < $end) && $bufferedLineReader->ready_0())) {
                $line = $bufferedLineReader->readLine_0();
                if ((\JS::length_0($line) > 1)) {
                    $abSqlTable->executeSQLStatement_1($line);
                }
            }
            $stringBuffer->append_1($this->commonSeps->SPACE);
            $stringBuffer->append_1($this->TABLE_LABEL);
            $stringBuffer->append_1($tableName);
            $stringBuffer->append_1($this->PORTION_RESTORED);
            return $stringBuffer->toString_0();
        } catch (\Throwable $jxN79288) {
            $jcN79288 = \JR::caught($jxN79288);
            if (($jcN79288 instanceof \java\lang\Exception)) {
                $e = $jcN79288;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGINGERROR)) {
                $this->logUtil->put_4("Restore Table Failed\nSQL Statement", $this, $this->METHOD_RESTORE_TABLE, $e);
            }
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $stringBuffer->append_1($this->TABLE_LABEL);
            $stringBuffer->append_1($tableName);
            $stringBuffer->append_1(' Restoration Failed');
            return $stringBuffer->toString_0();
            } else {
                throw $jxN79288;
            }
        }
    }
}

\org\allbinary\logic\communication\sql\AbSqlTableUtil::jclinit();

