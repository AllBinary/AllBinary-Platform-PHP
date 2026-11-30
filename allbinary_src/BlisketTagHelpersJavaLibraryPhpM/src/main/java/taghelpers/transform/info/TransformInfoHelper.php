<?php
// Generated Code Do Not Modify
namespace taghelpers\transform\info;

class TransformInfoHelper extends \admin\taghelpers\BasicTable {
    public $logUtil = null;
    public $portion = null;
    public static $jci_TransformInfoHelper = false;

    public static function jclinit() {
        if (self::$jci_TransformInfoHelper) {
            return;
        }
        self::$jci_TransformInfoHelper = true;
    }

    public function initFields_TransformInfoHelper() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_TransformInfoHelper_2($hashMap, $pageContext) {
        $this->jinit_BasicTable_0();
        $this->initFields_TransformInfoHelper();
        $this->portion = (new \org\allbinary\business\installer\Portion())->jinit_Portion_1($hashMap);
        return $this;
    }
    public function drop_0() {
        try {
            return \org\allbinary\data\tables\transform\info\TransformInfoEntityBuilder::getInstance_0()->dropTable_0();
        } catch (\Throwable $jxN69891) {
            $jcN69891 = \JR::caught($jxN69891);
            if (($jcN69891 instanceof \java\lang\Exception)) {
                $e = $jcN69891;
            $error = 'Failed to drop view info table';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->DROP, $e);
            }
            return $error;
            } else {
                throw $jxN69891;
            }
        }
    }
    public function create_0() {
        try {
            return \org\allbinary\data\tables\transform\info\TransformInfoEntityBuilder::getInstance_0()->createTable_0();
        } catch (\Throwable $jxN70172) {
            $jcN70172 = \JR::caught($jxN70172);
            if (($jcN70172 instanceof \java\lang\Exception)) {
                $e = $jcN70172;
            $error = 'Failed to create view info table';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'create()', $e);
            }
            return $error;
            } else {
                throw $jxN70172;
            }
        }
    }
    public function restore_0() {
        try {
            $success = 'Restore Successful';
            $result = \org\allbinary\logic\communication\sql\AbSqlTableUtil::getInstance_0()->restoreTable_2(\org\allbinary\data\tables\transform\info\TransformInfoEntityBuilder::getInstance_0(), $this->portion);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'restore()');
            }
            return $result;
        } catch (\Throwable $jxN70438) {
            $jcN70438 = \JR::caught($jxN70438);
            if (($jcN70438 instanceof \java\lang\Exception)) {
                $e = $jcN70438;
            $error = 'Failed to restore backup';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'restore()', $e);
            }
            return $error;
            } else {
                throw $jxN70438;
            }
        }
    }
    public function backup_0() {
        try {
            $success = 'Backup Successful';
            $result = \org\allbinary\logic\communication\sql\AbSqlTableUtil::getInstance_0()->backupTable_1(\org\allbinary\data\tables\transform\info\TransformInfoEntityBuilder::getInstance_0());
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'backup()');
            }
            return $result;
        } catch (\Throwable $jxN70917) {
            $jcN70917 = \JR::caught($jxN70917);
            if (($jcN70917 instanceof \java\lang\Exception)) {
                $e = $jcN70917;
            $error = 'Failed to make backup';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'backup()', $e);
            }
            return $error;
            } else {
                throw $jxN70917;
            }
        }
    }
}

\taghelpers\transform\info\TransformInfoHelper::jclinit();

