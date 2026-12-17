<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class PaymentHelper extends \admin\taghelpers\Table {
    public $logUtil = null;
    public $weblisketSession = null;
    public $request = null;
    public $value = null;
    public $portion = null;
    public static $jci_PaymentHelper = false;

    public static function jclinit() {
        if (self::$jci_PaymentHelper) {
            return;
        }
        self::$jci_PaymentHelper = true;
    }

    public function initFields_PaymentHelper() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_PaymentHelper_2($hashMap, $pageContext) {
        $this->jinit_Table_0();
        $this->initFields_PaymentHelper();
        $this->request = $pageContext->getRequest_0();
        $this->weblisketSession = (new \org\allbinary\logic\communication\http\request\session\WeblisketSession())->jinit_WeblisketSession_2($hashMap, $pageContext);
        $this->portion = (new \org\allbinary\business\installer\Portion())->jinit_Portion_1($hashMap);
        $this->getFormData_0();
        return $this;
    }
    public function getFormData_0() {
        $this->value = $this->request->getParameter_1('VALUE');
    }
    public function insert_0() {
        try {
            $success = 'Successfully Added Payment';
            $paymentEntity = \org\allbinary\data\tables\user\commerce\money\payment\PaymentEntityFactory::getInstance_0()->getPaymentEntityInstance_0();
            $paymentInterface = \org\allbinary\business\user\commerce\money\payment\PaymentFactory::getInstance_1($this->request);
            $paymentEntity->add_2($this->weblisketSession->getUserName_0(), $paymentInterface);
            $paymentEntity->setDefault_2($this->weblisketSession->getUserName_0(), \JR::box('Integer', $paymentEntity->getLastId_1($this->weblisketSession->getUserName_0())));
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'addPayment()');
            }
            return $success;
        } catch (\Throwable $jxN90710) {
            $jcN90710 = \JR::caught($jxN90710);
            if (($jcN90710 instanceof \java\lang\Exception)) {
                $e = $jcN90710;
            $error = 'Failed to add Payment';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'addPayment()', $e);
            }
            return $error;
            } else {
                throw $jxN90710;
            }
        }
    }
    public function select_0() {
        try {
            $success = 'Successfully Selected Payment';
            $paymentEntity = \org\allbinary\data\tables\user\commerce\money\payment\PaymentEntityFactory::getInstance_0()->getPaymentEntityInstance_0();
            $paymentEntity->setDefault_2($this->weblisketSession->getUserName_0(), \JR::box('Integer', $this->value));
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'selectPayment()');
            }
            return $success;
        } catch (\Throwable $jxN91347) {
            $jcN91347 = \JR::caught($jxN91347);
            if (($jcN91347 instanceof \java\lang\Exception)) {
                $e = $jcN91347;
            $error = 'Failed to select Payment';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'selectPayment()', $e);
            }
            return $error;
            } else {
                throw $jxN91347;
            }
        }
    }
    public function delete_0() {
        try {
            $success = 'Successfully Removed Payment';
            $paymentEntity = \org\allbinary\data\tables\user\commerce\money\payment\PaymentEntityFactory::getInstance_0()->getPaymentEntityInstance_0();
            $paymentEntity->remove_2($this->weblisketSession->getUserName_0(), \JR::box('Integer', $this->value));
            $paymentInterface = $paymentEntity->getDefault_1($this->weblisketSession->getUserName_0());
            if (($paymentInterface === null)) {
                $paymentEntity->setDefault_2($this->weblisketSession->getUserName_0(), \JR::box('Integer', $paymentEntity->getLastId_1($this->weblisketSession->getUserName_0())));
            }
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'removePayment()');
            }
            return $success;
        } catch (\Throwable $jxN91850) {
            $jcN91850 = \JR::caught($jxN91850);
            if (($jcN91850 instanceof \java\lang\Exception)) {
                $e = $jcN91850;
            $error = 'Failed to remove Payment';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'removePayment()', $e);
            }
            return $error;
            } else {
                throw $jxN91850;
            }
        }
    }
    public function drop_0() {
        try {
            $paymentEntity = \org\allbinary\data\tables\user\commerce\money\payment\PaymentEntityFactory::getInstance_0()->getPaymentEntityInstance_0();
            $success = $paymentEntity->dropTable_0();
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, $this->commonStrings->DROP);
            }
            return $success;
        } catch (\Throwable $jxN92540) {
            $jcN92540 = \JR::caught($jxN92540);
            if (($jcN92540 instanceof \java\lang\Exception)) {
                $e = $jcN92540;
            $error = 'Failed to drop Admin table';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->DROP, $e);
            }
            return $error;
            } else {
                throw $jxN92540;
            }
        }
    }
    public function create_0() {
        try {
            $paymentEntity = \org\allbinary\data\tables\user\commerce\money\payment\PaymentEntityFactory::getInstance_0()->getPaymentEntityInstance_0();
            $success = $paymentEntity->createTable_0();
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'create()');
            }
            return $success;
        } catch (\Throwable $jxN93017) {
            $jcN93017 = \JR::caught($jxN93017);
            if (($jcN93017 instanceof \java\lang\Exception)) {
                $e = $jcN93017;
            $error = 'Failed to create user table';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'create()', $e);
            }
            return $error;
            } else {
                throw $jxN93017;
            }
        }
    }
    public function restore_0() {
        try {
            $success = 'Restore Successful';
            $result = \org\allbinary\logic\communication\sql\AbSqlTableUtil::getInstance_0()->restoreTable_2(\org\allbinary\data\tables\user\commerce\money\payment\PaymentEntityFactory::getInstance_0()->getPaymentEntityInstance_0(), $this->portion);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'restore()');
            }
            return $result;
        } catch (\Throwable $jxN93464) {
            $jcN93464 = \JR::caught($jxN93464);
            if (($jcN93464 instanceof \java\lang\Exception)) {
                $e = $jcN93464;
            $error = 'Failed to restore backup';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'restore()', $e);
            }
            return $error;
            } else {
                throw $jxN93464;
            }
        }
    }
    public function backup_0() {
        try {
            $success = 'Backup Successful';
            $result = \org\allbinary\logic\communication\sql\AbSqlTableUtil::getInstance_0()->backupTable_1(\org\allbinary\data\tables\user\commerce\money\payment\PaymentEntityFactory::getInstance_0()->getPaymentEntityInstance_0());
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'backup()');
            }
            return $result;
        } catch (\Throwable $jxN93948) {
            $jcN93948 = \JR::caught($jxN93948);
            if (($jcN93948 instanceof \java\lang\Exception)) {
                $e = $jcN93948;
            $error = 'Failed to make backup';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'backup()', $e);
            }
            return $error;
            } else {
                throw $jxN93948;
            }
        }
    }
    public function update_0() {
        return $this->commonStrings->NOT_IMPLEMENTED;
    }
}

\admin\taghelpers\PaymentHelper::jclinit();

