<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class PaymentTransactionHelper extends \admin\taghelpers\BasicTable {
    public $logUtil = null;
    public $portion = null;
    public static $jci_PaymentTransactionHelper = false;

    public static function jclinit() {
        if (self::$jci_PaymentTransactionHelper) {
            return;
        }
        self::$jci_PaymentTransactionHelper = true;
    }

    public function initFields_PaymentTransactionHelper() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_PaymentTransactionHelper_2($hashMap, $pageContext) {
        $this->jinit_BasicTable_0();
        $this->initFields_PaymentTransactionHelper();
        $this->portion = (new \org\allbinary\business\installer\Portion())->jinit_Portion_1($hashMap);
        return $this;
    }
    public function drop_0() {
        try {
            $success = (new \org\allbinary\data\tables\user\commerce\money\payment\transaction\TransactionEntity())->jinit_TransactionEntity_0()->dropTable_0();
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, $this->commonStrings->DROP);
            }
            return $success;
        } catch (\Throwable $jxN71751) {
            $jcN71751 = \JR::caught($jxN71751);
            if (($jcN71751 instanceof \java\lang\Exception)) {
                $e = $jcN71751;
            $error = 'Failed to drop payment transaction result table';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->DROP, $e);
            }
            return $error;
            } else {
                throw $jxN71751;
            }
        }
    }
    public function create_0() {
        try {
            $success = (new \org\allbinary\data\tables\user\commerce\money\payment\transaction\TransactionEntity())->jinit_TransactionEntity_0()->createTable_0();
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'create()');
            }
            return $success;
        } catch (\Throwable $jxN72181) {
            $jcN72181 = \JR::caught($jxN72181);
            if (($jcN72181 instanceof \java\lang\Exception)) {
                $e = $jcN72181;
            $error = 'Failed to create payment transaction result table';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'create()', $e);
            }
            return $error;
            } else {
                throw $jxN72181;
            }
        }
    }
    public function restore_0() {
        try {
            $success = 'Restore Successful';
            $result = \org\allbinary\logic\communication\sql\AbSqlTableUtil::getInstance_0()->restoreTable_2((new \org\allbinary\data\tables\user\commerce\money\payment\transaction\TransactionEntity())->jinit_TransactionEntity_0(), $this->portion);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'restore()');
            }
            return $result;
        } catch (\Throwable $jxN72581) {
            $jcN72581 = \JR::caught($jxN72581);
            if (($jcN72581 instanceof \java\lang\Exception)) {
                $e = $jcN72581;
            $error = 'Failed to restore backup';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'restore()', $e);
            }
            return $error;
            } else {
                throw $jxN72581;
            }
        }
    }
    public function backup_0() {
        try {
            $success = 'Restore Successful';
            $result = \org\allbinary\logic\communication\sql\AbSqlTableUtil::getInstance_0()->backupTable_1((new \org\allbinary\data\tables\user\commerce\money\payment\transaction\TransactionEntity())->jinit_TransactionEntity_0());
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'backup()');
            }
            return $result;
        } catch (\Throwable $jxN73053) {
            $jcN73053 = \JR::caught($jxN73053);
            if (($jcN73053 instanceof \java\lang\Exception)) {
                $e = $jcN73053;
            $error = 'Failed to make backup';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'backup()', $e);
            }
            return $error;
            } else {
                throw $jxN73053;
            }
        }
    }
}

\admin\taghelpers\PaymentTransactionHelper::jclinit();

