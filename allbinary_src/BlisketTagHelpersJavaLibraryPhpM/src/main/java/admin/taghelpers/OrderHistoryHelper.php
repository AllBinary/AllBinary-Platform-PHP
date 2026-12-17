<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class OrderHistoryHelper extends \admin\taghelpers\BasicTable {
    public $logUtil = null;
    public $portion = null;
    public static $jci_OrderHistoryHelper = false;

    public static function jclinit() {
        if (self::$jci_OrderHistoryHelper) {
            return;
        }
        self::$jci_OrderHistoryHelper = true;
    }

    public function initFields_OrderHistoryHelper() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_OrderHistoryHelper_2($hashMap, $pageContext) {
        $this->jinit_BasicTable_0();
        $this->initFields_OrderHistoryHelper();
        $this->portion = (new \org\allbinary\business\installer\Portion())->jinit_Portion_1($hashMap);
        return $this;
    }
    public function drop_0() {
        try {
            $success = \org\allbinary\data\tables\user\commerce\inventory\order\OrderHistoryEntityFactory::getInstance_0()->dropTable_0();
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, $this->commonStrings->DROP);
            }
            return $success;
        } catch (\Throwable $jxN70870) {
            $jcN70870 = \JR::caught($jxN70870);
            if (($jcN70870 instanceof \java\lang\Exception)) {
                $e = $jcN70870;
            $error = 'Failed to drop order history table';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->DROP, $e);
            }
            return $error;
            } else {
                throw $jxN70870;
            }
        }
    }
    public function create_0() {
        try {
            $success = \org\allbinary\data\tables\user\commerce\inventory\order\OrderHistoryEntityFactory::getInstance_0()->createTable_0();
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'create()');
            }
            return $success;
        } catch (\Throwable $jxN71304) {
            $jcN71304 = \JR::caught($jxN71304);
            if (($jcN71304 instanceof \java\lang\Exception)) {
                $e = $jcN71304;
            $error = 'Failed to create new order history table';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'create()', $e);
            }
            return $error;
            } else {
                throw $jxN71304;
            }
        }
    }
    public function restore_0() {
        try {
            $success = 'Restore Successful';
            $result = \org\allbinary\logic\communication\sql\AbSqlTableUtil::getInstance_0()->restoreTable_2(\org\allbinary\data\tables\user\commerce\inventory\order\OrderHistoryEntityFactory::getInstance_0(), $this->portion);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'restore()');
            }
            return $result;
        } catch (\Throwable $jxN71708) {
            $jcN71708 = \JR::caught($jxN71708);
            if (($jcN71708 instanceof \java\lang\Exception)) {
                $e = $jcN71708;
            $error = 'Failed to restore backup';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'restore()', $e);
            }
            return $error;
            } else {
                throw $jxN71708;
            }
        }
    }
    public function backup_0() {
        try {
            $success = 'Restore Successful';
            $result = \org\allbinary\logic\communication\sql\AbSqlTableUtil::getInstance_0()->backupTable_1(\org\allbinary\data\tables\user\commerce\inventory\order\OrderHistoryEntityFactory::getInstance_0());
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'backup()');
            }
            return $result;
        } catch (\Throwable $jxN72187) {
            $jcN72187 = \JR::caught($jxN72187);
            if (($jcN72187 instanceof \java\lang\Exception)) {
                $e = $jcN72187;
            $error = 'Failed to make backup';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'backup()', $e);
            }
            return $error;
            } else {
                throw $jxN72187;
            }
        }
    }
}

\admin\taghelpers\OrderHistoryHelper::jclinit();

