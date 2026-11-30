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
        } catch (\Throwable $jxN68291) {
            $jcN68291 = \JR::caught($jxN68291);
            if (($jcN68291 instanceof \java\lang\Exception)) {
                $e = $jcN68291;
            $error = 'Failed to create table';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'create()', $e);
            }
            return $error;
            } else {
                throw $jxN68291;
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
        } catch (\Throwable $jxN68675) {
            $jcN68675 = \JR::caught($jxN68675);
            if (($jcN68675 instanceof \java\lang\Exception)) {
                $e = $jcN68675;
            $error = 'Failed to drop table';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->DROP, $e);
            }
            return $error;
            } else {
                throw $jxN68675;
            }
        }
    }
    public function restore_0() {
        try {
            $success = 'No Imp';
            return $success;
        } catch (\Throwable $jxN69089) {
            $jcN69089 = \JR::caught($jxN69089);
            if (($jcN69089 instanceof \java\lang\Exception)) {
                $e = $jcN69089;
            $error = 'Failed to restore backup';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'restore()', $e);
            }
            return $error;
            } else {
                throw $jxN69089;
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
        } catch (\Throwable $jxN69370) {
            $jcN69370 = \JR::caught($jxN69370);
            if (($jcN69370 instanceof \java\lang\Exception)) {
                $e = $jcN69370;
            $error = 'Failed to make backup';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'backup()', $e);
            }
            return $error;
            } else {
                throw $jxN69370;
            }
        }
    }
}

\admin\taghelpers\AdminConfigurationHelper::jclinit();

