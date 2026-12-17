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
        } catch (\Throwable $jxN71853) {
            $jcN71853 = \JR::caught($jxN71853);
            if (($jcN71853 instanceof \java\lang\Exception)) {
                $e = $jcN71853;
            $error = 'Failed to drop log table';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->DROP, $e);
            }
            return $error;
            } else {
                throw $jxN71853;
            }
        }
    }
    public function create_0() {
        try {
            return \org\allbinary\data\tables\log\LogTableEntityFactory::getInstance_0()->getLogTableEntityInstance_0()->createTable_0();
        } catch (\Throwable $jxN72142) {
            $jcN72142 = \JR::caught($jxN72142);
            if (($jcN72142 instanceof \java\lang\Exception)) {
                $e = $jcN72142;
            $error = 'Failed to create new log table';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'create()', $e);
            }
            return $error;
            } else {
                throw $jxN72142;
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
        } catch (\Throwable $jxN72416) {
            $jcN72416 = \JR::caught($jxN72416);
            if (($jcN72416 instanceof \java\lang\Exception)) {
                $e = $jcN72416;
            $error = 'Failed to restore backup';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'restore()', $e);
            }
            return $error;
            } else {
                throw $jxN72416;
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
        } catch (\Throwable $jxN72945) {
            $jcN72945 = \JR::caught($jxN72945);
            if (($jcN72945 instanceof \java\lang\Exception)) {
                $e = $jcN72945;
            $error = 'Failed to make backup';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'backup()', $e);
            }
            return $error;
            } else {
                throw $jxN72945;
            }
        }
    }
}

\admin\taghelpers\LogHelper::jclinit();

