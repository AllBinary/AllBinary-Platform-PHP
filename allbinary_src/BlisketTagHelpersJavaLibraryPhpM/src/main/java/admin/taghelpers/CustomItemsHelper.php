<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class CustomItemsHelper extends \admin\taghelpers\BasicTable {
    public $logUtil = null;
    public $portion = null;
    public static $jci_CustomItemsHelper = false;

    public static function jclinit() {
        if (self::$jci_CustomItemsHelper) {
            return;
        }
        self::$jci_CustomItemsHelper = true;
    }

    public function initFields_CustomItemsHelper() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_CustomItemsHelper_2($hashMap, $pageContext) {
        $this->jinit_BasicTable_0();
        $this->initFields_CustomItemsHelper();
        $this->portion = (new \org\allbinary\business\installer\Portion())->jinit_Portion_1($hashMap);
        return $this;
    }
    public function create_0() {
        try {
            $success = \org\allbinary\data\tables\user\commerce\inventory\item\customs\CustomItemsEntityFactory::getInstance_0()->getCustomItemsEntityInstance_0()->createTable_0();
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'create()');
            }
            return $success;
        } catch (\Throwable $jxN69883) {
            $jcN69883 = \JR::caught($jxN69883);
            if (($jcN69883 instanceof \java\lang\Exception)) {
                $e = $jcN69883;
            $error = 'Failed to create table';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'create()', $e);
            }
            return $error;
            } else {
                throw $jxN69883;
            }
        }
    }
    public function drop_0() {
        try {
            $success = \org\allbinary\data\tables\user\commerce\inventory\item\customs\CustomItemsEntityFactory::getInstance_0()->getCustomItemsEntityInstance_0()->dropTable_0();
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, $this->commonStrings->DROP);
            }
            return $success;
        } catch (\Throwable $jxN70295) {
            $jcN70295 = \JR::caught($jxN70295);
            if (($jcN70295 instanceof \java\lang\Exception)) {
                $e = $jcN70295;
            $error = 'Failed to drop pricing tables';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->DROP, $e);
            }
            return $error;
            } else {
                throw $jxN70295;
            }
        }
    }
    public function restore_0() {
        try {
            $success = 'Restore Successful';
            $result = \org\allbinary\logic\communication\sql\AbSqlTableUtil::getInstance_0()->restoreTable_2(\org\allbinary\data\tables\user\commerce\inventory\item\customs\CustomItemsEntityFactory::getInstance_0()->getCustomItemsEntityInstance_0(), $this->portion);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'restore()');
            }
            return $result;
        } catch (\Throwable $jxN70737) {
            $jcN70737 = \JR::caught($jxN70737);
            if (($jcN70737 instanceof \java\lang\Exception)) {
                $e = $jcN70737;
            $error = 'Failed to restore backup';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'restore()', $e);
            }
            return $error;
            } else {
                throw $jxN70737;
            }
        }
    }
    public function backup_0() {
        try {
            $success = 'Backup Successful';
            $result = \org\allbinary\logic\communication\sql\AbSqlTableUtil::getInstance_0()->backupTable_1(\org\allbinary\data\tables\user\commerce\inventory\item\customs\CustomItemsEntityFactory::getInstance_0()->getCustomItemsEntityInstance_0());
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'backup()');
            }
            return $result;
        } catch (\Throwable $jxN71224) {
            $jcN71224 = \JR::caught($jxN71224);
            if (($jcN71224 instanceof \java\lang\Exception)) {
                $e = $jcN71224;
            $error = 'Failed to make backup';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'backup()', $e);
            }
            return $error;
            } else {
                throw $jxN71224;
            }
        }
    }
}

\admin\taghelpers\CustomItemsHelper::jclinit();

