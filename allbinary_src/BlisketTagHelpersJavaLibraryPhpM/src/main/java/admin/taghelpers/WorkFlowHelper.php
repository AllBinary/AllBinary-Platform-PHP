<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class WorkFlowHelper extends \admin\taghelpers\BasicTable {
    public $logUtil = null;
    public $hashMap = null;
    public $pageContext = null;
    public $portion = null;
    public static $jci_WorkFlowHelper = false;

    public static function jclinit() {
        if (self::$jci_WorkFlowHelper) {
            return;
        }
        self::$jci_WorkFlowHelper = true;
    }

    public function initFields_WorkFlowHelper() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_WorkFlowHelper_2($hashMap, $pageContext) {
        $this->jinit_BasicTable_0();
        $this->initFields_WorkFlowHelper();
        $this->hashMap = $hashMap;
        $this->pageContext = $pageContext;
        $this->portion = (new \org\allbinary\business\installer\Portion())->jinit_Portion_1($hashMap);
        return $this;
    }
    public function drop_0() {
        try {
            return \org\allbinary\data\tables\workflow\WorkFlowEntityFactory::getInstance_0()->create2_0()->dropTable_0();
        } catch (\Throwable $jxN70042) {
            $jcN70042 = \JR::caught($jxN70042);
            if (($jcN70042 instanceof \java\lang\Exception)) {
                $e = $jcN70042;
            $error = 'Failed to drop view info table';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->DROP, $e);
            }
            return $error;
            } else {
                throw $jxN70042;
            }
        }
    }
    public function create_0() {
        try {
            return \org\allbinary\data\tables\workflow\WorkFlowEntityFactory::getInstance_0()->create2_0()->createTable_0();
        } catch (\Throwable $jxN70331) {
            $jcN70331 = \JR::caught($jxN70331);
            if (($jcN70331 instanceof \java\lang\Exception)) {
                $e = $jcN70331;
            $error = 'Failed to create workflow table';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'create()', $e);
            }
            return $error;
            } else {
                throw $jxN70331;
            }
        }
    }
    public function restore_0() {
        try {
            $success = 'Restore Successful';
            $result = \org\allbinary\logic\communication\sql\AbSqlTableUtil::getInstance_0()->restoreTable_2(\org\allbinary\data\tables\workflow\WorkFlowEntityFactory::getInstance_0()->create2_0(), $this->portion);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'restore()');
            }
            return $result;
        } catch (\Throwable $jxN70605) {
            $jcN70605 = \JR::caught($jxN70605);
            if (($jcN70605 instanceof \java\lang\Exception)) {
                $e = $jcN70605;
            $error = 'Failed to restore backup';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'restore()', $e);
            }
            return $error;
            } else {
                throw $jxN70605;
            }
        }
    }
    public function backup_0() {
        try {
            $success = 'Restore Successful';
            $result = \org\allbinary\logic\communication\sql\AbSqlTableUtil::getInstance_0()->backupTable_1(\org\allbinary\data\tables\workflow\WorkFlowEntityFactory::getInstance_0()->create2_0());
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'backup()');
            }
            return $result;
        } catch (\Throwable $jxN71092) {
            $jcN71092 = \JR::caught($jxN71092);
            if (($jcN71092 instanceof \java\lang\Exception)) {
                $e = $jcN71092;
            $error = 'Failed to make backup';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'backup()', $e);
            }
            return $error;
            } else {
                throw $jxN71092;
            }
        }
    }
}

\admin\taghelpers\WorkFlowHelper::jclinit();

