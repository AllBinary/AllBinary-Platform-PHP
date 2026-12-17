<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class InitHelper extends \admin\taghelpers\BasicTable {
    public $logUtil = null;
    public static $jci_InitHelper = false;

    public static function jclinit() {
        if (self::$jci_InitHelper) {
            return;
        }
        self::$jci_InitHelper = true;
    }

    public function initFields_InitHelper() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_InitHelper_2($hashMap, $pageContext) {
        $this->jinit_BasicTable_0();
        $this->initFields_InitHelper();
        return $this;
    }
    public function drop_0() {
        try {
            if ((new \org\allbinary\business\init\InitInfoEntity())->jinit_InitInfoEntity_0()->dropTable_0()) {
                return 'Table Dropped Successfully';
            } else {
                return 'Failed To Drop Table';
            }
        } catch (\Throwable $jxN70786) {
            $jcN70786 = \JR::caught($jxN70786);
            if (($jcN70786 instanceof \java\lang\Exception)) {
                $e = $jcN70786;
            $error = 'Failed to drop log table';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->DROP, $e);
            }
            return $error;
            } else {
                throw $jxN70786;
            }
        }
    }
    public function create_0() {
        try {
            return (new \org\allbinary\business\init\InitInfoEntity())->jinit_InitInfoEntity_0()->createTable_0();
        } catch (\Throwable $jxN71079) {
            $jcN71079 = \JR::caught($jxN71079);
            if (($jcN71079 instanceof \java\lang\Exception)) {
                $e = $jcN71079;
            $error = 'Failed to create new log table';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'create()', $e);
            }
            return $error;
            } else {
                throw $jxN71079;
            }
        }
    }
    public function view_0() {
        try {
            $success = 'Fix Me';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'view()');
            }
            return $success;
        } catch (\Throwable $jxN71341) {
            $jcN71341 = \JR::caught($jxN71341);
            if (($jcN71341 instanceof \java\lang\Exception)) {
                $e = $jcN71341;
            $error = 'Failed to view Log table';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'view()', $e);
            }
            return $error;
            } else {
                throw $jxN71341;
            }
        }
    }
    public function restore_0() {
        try {
            $success = 'Restore Successful';
            $result = 'Fix Me';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'restore()');
            }
            return $result;
        } catch (\Throwable $jxN71729) {
            $jcN71729 = \JR::caught($jxN71729);
            if (($jcN71729 instanceof \java\lang\Exception)) {
                $e = $jcN71729;
            $error = 'Failed to restore backup';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'restore()', $e);
            }
            return $error;
            } else {
                throw $jxN71729;
            }
        }
    }
    public function backup_0() {
        try {
            $success = 'Restore Successful';
            $result = 'Fix Me';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'backup()');
            }
            return $result;
        } catch (\Throwable $jxN72148) {
            $jcN72148 = \JR::caught($jxN72148);
            if (($jcN72148 instanceof \java\lang\Exception)) {
                $e = $jcN72148;
            $error = 'Failed to make backup';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'backup()', $e);
            }
            return $error;
            } else {
                throw $jxN72148;
            }
        }
    }
}

\admin\taghelpers\InitHelper::jclinit();

