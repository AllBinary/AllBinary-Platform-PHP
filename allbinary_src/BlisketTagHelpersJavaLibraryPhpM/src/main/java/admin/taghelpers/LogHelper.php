<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class LogHelper extends \admin\taghelpers\BasicTable {
    public $logUtil = null;
    public $portion = null;
    public static $jci_LogHelper = false;

    public static function jclinit() {
        if (self::$jci_LogHelper) {
            return;
        }
        self::$jci_LogHelper = true;
    }

    public function initFields_LogHelper() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_LogHelper_2($hashMap, $pageContext) {
        $this->jinit_BasicTable_0();
        $this->initFields_LogHelper();
        $this->portion = (new \org\allbinary\business\installer\Portion())->jinit_Portion_1($hashMap);
        return $this;
    }
    public function drop_0() {
        try {
            return \org\allbinary\data\tables\log\LogTableEntityFactory::getInstance_0()->getLogTableEntityInstance_0()->dropTable_0();
        } catch (\Throwable $jxN71798) {
            $jcN71798 = \JR::caught($jxN71798);
            if (($jcN71798 instanceof \java\lang\Exception)) {
                $e = $jcN71798;
            $error = 'Failed to drop log table';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->DROP, $e);
            }
            return $error;
            } else {
                throw $jxN71798;
            }
        }
    }
    public function create_0() {
        try {
            return \org\allbinary\data\tables\log\LogTableEntityFactory::getInstance_0()->getLogTableEntityInstance_0()->createTable_0();
        } catch (\Throwable $jxN72087) {
            $jcN72087 = \JR::caught($jxN72087);
            if (($jcN72087 instanceof \java\lang\Exception)) {
                $e = $jcN72087;
            $error = 'Failed to create new log table';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'create()', $e);
            }
            return $error;
            } else {
                throw $jxN72087;
            }
        }
    }
    public function restore_0() {
        try {
            $success = 'Restore Successful';
            $logTableEntity = \org\allbinary\data\tables\log\LogTableEntityFactory::getInstance_0()->getLogTableEntityInstance_0();
            $result = \org\allbinary\logic\communication\sql\AbSqlTableUtil::getInstance_0()->restoreTable_2($logTableEntity, $this->portion);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'restore()');
            }
            return $result;
        } catch (\Throwable $jxN72361) {
            $jcN72361 = \JR::caught($jxN72361);
            if (($jcN72361 instanceof \java\lang\Exception)) {
                $e = $jcN72361;
            $error = 'Failed to restore backup';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'restore()', $e);
            }
            return $error;
            } else {
                throw $jxN72361;
            }
        }
    }
    public function backup_0() {
        try {
            $success = 'Backup Successful';
            $result = \org\allbinary\logic\communication\sql\AbSqlTableUtil::getInstance_0()->backupTable_1(\org\allbinary\data\tables\log\LogTableEntityFactory::getInstance_0()->getLogTableEntityInstance_0());
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'backup()');
            }
            return $result;
        } catch (\Throwable $jxN72890) {
            $jcN72890 = \JR::caught($jxN72890);
            if (($jcN72890 instanceof \java\lang\Exception)) {
                $e = $jcN72890;
            $error = 'Failed to make backup';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'backup()', $e);
            }
            return $error;
            } else {
                throw $jxN72890;
            }
        }
    }
}

\admin\taghelpers\LogHelper::jclinit();

