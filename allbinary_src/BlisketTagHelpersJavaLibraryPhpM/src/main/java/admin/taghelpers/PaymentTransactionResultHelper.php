<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class PaymentTransactionResultHelper extends \admin\taghelpers\BasicTable {
    public $logUtil = null;
    public $portion = null;
    public static $jci_PaymentTransactionResultHelper = false;

    public static function jclinit() {
        if (self::$jci_PaymentTransactionResultHelper) {
            return;
        }
        self::$jci_PaymentTransactionResultHelper = true;
    }

    public function initFields_PaymentTransactionResultHelper() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_PaymentTransactionResultHelper_2($hashMap, $pageContext) {
        $this->jinit_BasicTable_0();
        $this->initFields_PaymentTransactionResultHelper();
        $this->portion = (new \org\allbinary\business\installer\Portion())->jinit_Portion_1($hashMap);
        return $this;
    }
    public function drop_0() {
        try {
            $success = (new \org\allbinary\data\tables\user\commerce\money\payment\transaction\TransactionResultEntity())->jinit_TransactionResultEntity_0()->dropTable_0();
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, $this->commonStrings->DROP);
            }
            return $success;
        } catch (\Throwable $jxN71909) {
            $jcN71909 = \JR::caught($jxN71909);
            if (($jcN71909 instanceof \java\lang\Exception)) {
                $e = $jcN71909;
            $error = 'Failed to drop payment transaction result table';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->DROP, $e);
            }
            return $error;
            } else {
                throw $jxN71909;
            }
        }
    }
    public function create_0() {
        try {
            $success = (new \org\allbinary\data\tables\user\commerce\money\payment\transaction\TransactionResultEntity())->jinit_TransactionResultEntity_0()->createTable_0();
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'create()');
            }
            return $success;
        } catch (\Throwable $jxN72339) {
            $jcN72339 = \JR::caught($jxN72339);
            if (($jcN72339 instanceof \java\lang\Exception)) {
                $e = $jcN72339;
            $error = 'Failed to create payment transaction result table';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'create()', $e);
            }
            return $error;
            } else {
                throw $jxN72339;
            }
        }
    }
    public function restore_0() {
        try {
            $success = 'Restore Successful';
            $result = \org\allbinary\logic\communication\sql\AbSqlTableUtil::getInstance_0()->restoreTable_2((new \org\allbinary\data\tables\user\commerce\money\payment\transaction\TransactionResultEntity())->jinit_TransactionResultEntity_0(), $this->portion);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'restore()');
            }
            return $result;
        } catch (\Throwable $jxN72739) {
            $jcN72739 = \JR::caught($jxN72739);
            if (($jcN72739 instanceof \java\lang\Exception)) {
                $e = $jcN72739;
            $error = 'Failed to restore backup';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'restore()', $e);
            }
            return $error;
            } else {
                throw $jxN72739;
            }
        }
    }
    public function backup_0() {
        try {
            $success = 'Restore Successful';
            $result = \org\allbinary\logic\communication\sql\AbSqlTableUtil::getInstance_0()->backupTable_1((new \org\allbinary\data\tables\user\commerce\money\payment\transaction\TransactionResultEntity())->jinit_TransactionResultEntity_0());
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'backup()');
            }
            return $result;
        } catch (\Throwable $jxN73214) {
            $jcN73214 = \JR::caught($jxN73214);
            if (($jcN73214 instanceof \java\lang\Exception)) {
                $e = $jcN73214;
            $error = 'Failed to make backup';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'backup()', $e);
            }
            return $error;
            } else {
                throw $jxN73214;
            }
        }
    }
}

\admin\taghelpers\PaymentTransactionResultHelper::jclinit();

