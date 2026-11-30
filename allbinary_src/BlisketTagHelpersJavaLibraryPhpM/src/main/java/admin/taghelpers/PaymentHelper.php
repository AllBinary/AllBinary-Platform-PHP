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
        } catch (\Throwable $jxN89694) {
            $jcN89694 = \JR::caught($jxN89694);
            if (($jcN89694 instanceof \java\lang\Exception)) {
                $e = $jcN89694;
            $error = 'Failed to add Payment';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'addPayment()', $e);
            }
            return $error;
            } else {
                throw $jxN89694;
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
        } catch (\Throwable $jxN90331) {
            $jcN90331 = \JR::caught($jxN90331);
            if (($jcN90331 instanceof \java\lang\Exception)) {
                $e = $jcN90331;
            $error = 'Failed to select Payment';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'selectPayment()', $e);
            }
            return $error;
            } else {
                throw $jxN90331;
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
        } catch (\Throwable $jxN90834) {
            $jcN90834 = \JR::caught($jxN90834);
            if (($jcN90834 instanceof \java\lang\Exception)) {
                $e = $jcN90834;
            $error = 'Failed to remove Payment';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'removePayment()', $e);
            }
            return $error;
            } else {
                throw $jxN90834;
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
        } catch (\Throwable $jxN91524) {
            $jcN91524 = \JR::caught($jxN91524);
            if (($jcN91524 instanceof \java\lang\Exception)) {
                $e = $jcN91524;
            $error = 'Failed to drop Admin table';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->DROP, $e);
            }
            return $error;
            } else {
                throw $jxN91524;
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
        } catch (\Throwable $jxN92001) {
            $jcN92001 = \JR::caught($jxN92001);
            if (($jcN92001 instanceof \java\lang\Exception)) {
                $e = $jcN92001;
            $error = 'Failed to create user table';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'create()', $e);
            }
            return $error;
            } else {
                throw $jxN92001;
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
        } catch (\Throwable $jxN92448) {
            $jcN92448 = \JR::caught($jxN92448);
            if (($jcN92448 instanceof \java\lang\Exception)) {
                $e = $jcN92448;
            $error = 'Failed to restore backup';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'restore()', $e);
            }
            return $error;
            } else {
                throw $jxN92448;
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
        } catch (\Throwable $jxN92932) {
            $jcN92932 = \JR::caught($jxN92932);
            if (($jcN92932 instanceof \java\lang\Exception)) {
                $e = $jcN92932;
            $error = 'Failed to make backup';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'backup()', $e);
            }
            return $error;
            } else {
                throw $jxN92932;
            }
        }
    }
    public function update_0() {
        return $this->commonStrings->NOT_IMPLEMENTED;
    }
}

\admin\taghelpers\PaymentHelper::jclinit();

