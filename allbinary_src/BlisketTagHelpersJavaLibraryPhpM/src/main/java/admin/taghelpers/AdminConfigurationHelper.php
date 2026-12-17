<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class AdminConfigurationHelper extends \admin\taghelpers\BasicTable {
    public $logUtil = null;
    public static $jci_AdminConfigurationHelper = false;

    public static function jclinit() {
        if (self::$jci_AdminConfigurationHelper) {
            return;
        }
        self::$jci_AdminConfigurationHelper = true;
    }

    public function initFields_AdminConfigurationHelper() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_AdminConfigurationHelper_2($hashMap, $pageContext) {
        $this->jinit_BasicTable_0();
        $this->initFields_AdminConfigurationHelper();
        return $this;
    }
    public function create_0() {
        try {
            $success = 'No Imp';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'create()');
            }
            return $success;
        } catch (\Throwable $jxN68310) {
            $jcN68310 = \JR::caught($jxN68310);
            if (($jcN68310 instanceof \java\lang\Exception)) {
                $e = $jcN68310;
            $error = 'Failed to create table';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'create()', $e);
            }
            return $error;
            } else {
                throw $jxN68310;
            }
        }
    }
    public function drop_0() {
        try {
            $success = 'No Imp';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, $this->commonStrings->DROP);
            }
            return $success;
        } catch (\Throwable $jxN68694) {
            $jcN68694 = \JR::caught($jxN68694);
            if (($jcN68694 instanceof \java\lang\Exception)) {
                $e = $jcN68694;
            $error = 'Failed to drop table';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->DROP, $e);
            }
            return $error;
            } else {
                throw $jxN68694;
            }
        }
    }
    public function restore_0() {
        try {
            $success = 'No Imp';
            return $success;
        } catch (\Throwable $jxN69108) {
            $jcN69108 = \JR::caught($jxN69108);
            if (($jcN69108 instanceof \java\lang\Exception)) {
                $e = $jcN69108;
            $error = 'Failed to restore backup';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'restore()', $e);
            }
            return $error;
            } else {
                throw $jxN69108;
            }
        }
    }
    public function backup_0() {
        try {
            $success = 'Backup Successful';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'backup()');
            }
            return $success;
        } catch (\Throwable $jxN69389) {
            $jcN69389 = \JR::caught($jxN69389);
            if (($jcN69389 instanceof \java\lang\Exception)) {
                $e = $jcN69389;
            $error = 'Failed to make backup';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'backup()', $e);
            }
            return $error;
            } else {
                throw $jxN69389;
            }
        }
    }
}

\admin\taghelpers\AdminConfigurationHelper::jclinit();

