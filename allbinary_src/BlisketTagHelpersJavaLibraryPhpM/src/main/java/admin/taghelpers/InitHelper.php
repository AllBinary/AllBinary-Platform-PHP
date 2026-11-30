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
        } catch (\Throwable $jxN70743) {
            $jcN70743 = \JR::caught($jxN70743);
            if (($jcN70743 instanceof \java\lang\Exception)) {
                $e = $jcN70743;
            $error = 'Failed to drop log table';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->DROP, $e);
            }
            return $error;
            } else {
                throw $jxN70743;
            }
        }
    }
    public function create_0() {
        try {
            return (new \org\allbinary\business\init\InitInfoEntity())->jinit_InitInfoEntity_0()->createTable_0();
        } catch (\Throwable $jxN71036) {
            $jcN71036 = \JR::caught($jxN71036);
            if (($jcN71036 instanceof \java\lang\Exception)) {
                $e = $jcN71036;
            $error = 'Failed to create new log table';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'create()', $e);
            }
            return $error;
            } else {
                throw $jxN71036;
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
        } catch (\Throwable $jxN71298) {
            $jcN71298 = \JR::caught($jxN71298);
            if (($jcN71298 instanceof \java\lang\Exception)) {
                $e = $jcN71298;
            $error = 'Failed to view Log table';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'view()', $e);
            }
            return $error;
            } else {
                throw $jxN71298;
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
        } catch (\Throwable $jxN71686) {
            $jcN71686 = \JR::caught($jxN71686);
            if (($jcN71686 instanceof \java\lang\Exception)) {
                $e = $jcN71686;
            $error = 'Failed to restore backup';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'restore()', $e);
            }
            return $error;
            } else {
                throw $jxN71686;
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
        } catch (\Throwable $jxN72105) {
            $jcN72105 = \JR::caught($jxN72105);
            if (($jcN72105 instanceof \java\lang\Exception)) {
                $e = $jcN72105;
            $error = 'Failed to make backup';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'backup()', $e);
            }
            return $error;
            } else {
                throw $jxN72105;
            }
        }
    }
}

\admin\taghelpers\InitHelper::jclinit();

