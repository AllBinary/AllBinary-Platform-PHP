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
        } catch (\Throwable $jxN70008) {
            $jcN70008 = \JR::caught($jxN70008);
            if (($jcN70008 instanceof \java\lang\Exception)) {
                $e = $jcN70008;
            $error = 'Failed to drop view info table';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->DROP, $e);
            }
            return $error;
            } else {
                throw $jxN70008;
            }
        }
    }
    public function create_0() {
        try {
            return \org\allbinary\data\tables\workflow\WorkFlowEntityFactory::getInstance_0()->create2_0()->createTable_0();
        } catch (\Throwable $jxN70297) {
            $jcN70297 = \JR::caught($jxN70297);
            if (($jcN70297 instanceof \java\lang\Exception)) {
                $e = $jcN70297;
            $error = 'Failed to create workflow table';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'create()', $e);
            }
            return $error;
            } else {
                throw $jxN70297;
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
        } catch (\Throwable $jxN70571) {
            $jcN70571 = \JR::caught($jxN70571);
            if (($jcN70571 instanceof \java\lang\Exception)) {
                $e = $jcN70571;
            $error = 'Failed to restore backup';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'restore()', $e);
            }
            return $error;
            } else {
                throw $jxN70571;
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
        } catch (\Throwable $jxN71058) {
            $jcN71058 = \JR::caught($jxN71058);
            if (($jcN71058 instanceof \java\lang\Exception)) {
                $e = $jcN71058;
            $error = 'Failed to make backup';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'backup()', $e);
            }
            return $error;
            } else {
                throw $jxN71058;
            }
        }
    }
}

\admin\taghelpers\WorkFlowHelper::jclinit();

