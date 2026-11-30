<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class PaymentGatewayHelper extends \admin\taghelpers\BasicTable {
    public $logUtil = null;
    public $weblisketSession = null;
    public $httpServletRequest = null;
    public $portion = null;
    public static $jci_PaymentGatewayHelper = false;

    public static function jclinit() {
        if (self::$jci_PaymentGatewayHelper) {
            return;
        }
        self::$jci_PaymentGatewayHelper = true;
    }

    public function initFields_PaymentGatewayHelper() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_PaymentGatewayHelper_2($hashMap, $pageContext) {
        $this->jinit_BasicTable_0();
        $this->initFields_PaymentGatewayHelper();
        try {
            $this->weblisketSession = (new \org\allbinary\logic\communication\http\request\session\WeblisketSession())->jinit_WeblisketSession_2($hashMap, $pageContext);
            $this->httpServletRequest = $pageContext->getRequest_0();
            $this->portion = (new \org\allbinary\business\installer\Portion())->jinit_Portion_1($hashMap);
        } catch (\Throwable $jxN71302) {
            $jcN71302 = \JR::caught($jxN71302);
            if (($jcN71302 instanceof \java\lang\Exception)) {
                $e = $jcN71302;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->PAYMENTERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->CONSTRUCTOR, $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN71302;
            }
        }
        return $this;
    }
    public function insert_0() {
        try {
            $paymentGatewayInterface = (new \org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayInterfaceFactory())->jinit_PaymentGatewayInterfaceFactory_0()->getInstance_1($this->httpServletRequest);
            $paymentGatewayInterface->setStoreName_1($this->weblisketSession->getStoreName_0());
            \org\allbinary\data\tables\user\commerce\money\payment\gateway\PaymentGatewayEntityFactory::getInstance_0()->add_1($paymentGatewayInterface);
            $success = 'Successfully Added New Payment Gateway';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'insert()');
            }
            return (\JR::s($success) . '<br/>');
        } catch (\Throwable $jxN71706) {
            $jcN71706 = \JR::caught($jxN71706);
            if (($jcN71706 instanceof \java\lang\Exception)) {
                $e = $jcN71706;
            $error = 'Failed to add';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'add()', $e);
            }
            return ((((\JR::s($error) . '<br>') . 'Exception: ') . \JR::str($e)) . '<br>');
            } else {
                throw $jxN71706;
            }
        }
    }
    public function update_0() {
        try {
            $paymentGatewayInterface = (new \org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayInterfaceFactory())->jinit_PaymentGatewayInterfaceFactory_0()->getInstance_1($this->httpServletRequest);
            $paymentGatewayInterface->setStoreName_1($this->weblisketSession->getStoreName_0());
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
                $stringBuffer->append_1('Gateway Name: ');
                $stringBuffer->append_1($paymentGatewayInterface->getName_0());
                $stringBuffer->append_1(' HashMap=');
                $stringBuffer->append_1(\JV::toString_0($paymentGatewayInterface->toHashMap_1(true)));
                $this->logUtil->putF_3($stringBuffer->toString_0(), $this, 'update()');
            }
            \org\allbinary\data\tables\user\commerce\money\payment\gateway\PaymentGatewayEntityFactory::getInstance_0()->update_1($paymentGatewayInterface);
            $success = 'Successfully Updated Payment Gateway information';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'update()');
            }
            return (\JR::s($success) . '<br/>');
        } catch (\Throwable $jxN72281) {
            $jcN72281 = \JR::caught($jxN72281);
            if (($jcN72281 instanceof \java\lang\Exception)) {
                $e = $jcN72281;
            $error = 'Failed to update payment gateway information';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'update()', $e);
            }
            return ((((\JR::s($error) . '<br/>') . 'Exception: ') . \JR::str($e)) . '<br/>');
            } else {
                throw $jxN72281;
            }
        }
    }
    public function delete_0() {
        try {
            $paymentGatewayInterface = (new \org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayInterfaceFactory())->jinit_PaymentGatewayInterfaceFactory_0()->getInstance_1($this->httpServletRequest);
            $paymentGatewayInterface->setStoreName_1($this->weblisketSession->getStoreName_0());
            $storeName = $paymentGatewayInterface->getStoreName_0();
            $gatewayName = $paymentGatewayInterface->getName_0();
            \org\allbinary\data\tables\user\commerce\money\payment\gateway\PaymentGatewayEntityFactory::getInstance_0()->remove_2($storeName, \org\allbinary\business\user\commerce\money\payment\types\BasicPaymentTypeUtil::getInstance_0()->get_1($gatewayName));
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $stringBuffer->append_1('Successfully Removed payment gateway where store name=');
            $stringBuffer->append_1($storeName);
            $stringBuffer->append_1(' and gateway name=');
            $stringBuffer->append_1($gatewayName);
            $success = $stringBuffer->toString_0();
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'delete()');
            }
            return (\JR::s($success) . '<br/>');
        } catch (\Throwable $jxN73153) {
            $jcN73153 = \JR::caught($jxN73153);
            if (($jcN73153 instanceof \java\lang\Exception)) {
                $e = $jcN73153;
            $error = 'Failed to remove payment gateway from table';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'remove()', $e);
            }
            return ((((\JR::s($error) . '<br/>') . 'Exception: ') . \JR::str($e)) . '<br>');
            } else {
                throw $jxN73153;
            }
        }
    }
    public function drop_0() {
        try {
            $success = \org\allbinary\data\tables\user\commerce\money\payment\gateway\PaymentGatewayEntityFactory::getInstance_0()->dropTable_0();
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, $this->commonStrings->DROP);
            }
            return $success;
        } catch (\Throwable $jxN74016) {
            $jcN74016 = \JR::caught($jxN74016);
            if (($jcN74016 instanceof \java\lang\Exception)) {
                $e = $jcN74016;
            $error = 'Failed to drop payment transaction result table';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->DROP, $e);
            }
            return $error;
            } else {
                throw $jxN74016;
            }
        }
    }
    public function create_0() {
        try {
            $success = \org\allbinary\data\tables\user\commerce\money\payment\gateway\PaymentGatewayEntityFactory::getInstance_0()->createTable_0();
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'create()');
            }
            return $success;
        } catch (\Throwable $jxN74450) {
            $jcN74450 = \JR::caught($jxN74450);
            if (($jcN74450 instanceof \java\lang\Exception)) {
                $e = $jcN74450;
            $error = 'Failed to create payment transaction result table';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'create()', $e);
            }
            return $error;
            } else {
                throw $jxN74450;
            }
        }
    }
    public function restore_0() {
        try {
            $success = 'Restore Successful';
            $result = \org\allbinary\logic\communication\sql\AbSqlTableUtil::getInstance_0()->restoreTable_2(\org\allbinary\data\tables\user\commerce\money\payment\gateway\PaymentGatewayEntityFactory::getInstance_0(), $this->portion);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'restore()');
            }
            return $result;
        } catch (\Throwable $jxN74854) {
            $jcN74854 = \JR::caught($jxN74854);
            if (($jcN74854 instanceof \java\lang\Exception)) {
                $e = $jcN74854;
            $error = 'Failed to restore backup';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'restore()', $e);
            }
            return $error;
            } else {
                throw $jxN74854;
            }
        }
    }
    public function backup_0() {
        try {
            $success = 'Restore Successful';
            $result = \org\allbinary\logic\communication\sql\AbSqlTableUtil::getInstance_0()->backupTable_1(\org\allbinary\data\tables\user\commerce\money\payment\gateway\PaymentGatewayEntityFactory::getInstance_0());
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'backup()');
            }
            return $result;
        } catch (\Throwable $jxN75333) {
            $jcN75333 = \JR::caught($jxN75333);
            if (($jcN75333 instanceof \java\lang\Exception)) {
                $e = $jcN75333;
            $error = 'Failed to make backup';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'backup()', $e);
            }
            return $error;
            } else {
                throw $jxN75333;
            }
        }
    }
}

\admin\taghelpers\PaymentGatewayHelper::jclinit();

