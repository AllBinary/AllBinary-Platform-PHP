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
        } catch (\Throwable $jxN71349) {
            $jcN71349 = \JR::caught($jxN71349);
            if (($jcN71349 instanceof \java\lang\Exception)) {
                $e = $jcN71349;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->PAYMENTERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->CONSTRUCTOR, $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN71349;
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
        } catch (\Throwable $jxN71753) {
            $jcN71753 = \JR::caught($jxN71753);
            if (($jcN71753 instanceof \java\lang\Exception)) {
                $e = $jcN71753;
            $error = 'Failed to add';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'add()', $e);
            }
            return ((((\JR::s($error) . '<br>') . 'Exception: ') . \JR::str($e)) . '<br>');
            } else {
                throw $jxN71753;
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
        } catch (\Throwable $jxN72328) {
            $jcN72328 = \JR::caught($jxN72328);
            if (($jcN72328 instanceof \java\lang\Exception)) {
                $e = $jcN72328;
            $error = 'Failed to update payment gateway information';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'update()', $e);
            }
            return ((((\JR::s($error) . '<br/>') . 'Exception: ') . \JR::str($e)) . '<br/>');
            } else {
                throw $jxN72328;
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
        } catch (\Throwable $jxN73200) {
            $jcN73200 = \JR::caught($jxN73200);
            if (($jcN73200 instanceof \java\lang\Exception)) {
                $e = $jcN73200;
            $error = 'Failed to remove payment gateway from table';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'remove()', $e);
            }
            return ((((\JR::s($error) . '<br/>') . 'Exception: ') . \JR::str($e)) . '<br>');
            } else {
                throw $jxN73200;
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
        } catch (\Throwable $jxN74063) {
            $jcN74063 = \JR::caught($jxN74063);
            if (($jcN74063 instanceof \java\lang\Exception)) {
                $e = $jcN74063;
            $error = 'Failed to drop payment transaction result table';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->DROP, $e);
            }
            return $error;
            } else {
                throw $jxN74063;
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
        } catch (\Throwable $jxN74497) {
            $jcN74497 = \JR::caught($jxN74497);
            if (($jcN74497 instanceof \java\lang\Exception)) {
                $e = $jcN74497;
            $error = 'Failed to create payment transaction result table';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'create()', $e);
            }
            return $error;
            } else {
                throw $jxN74497;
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
        } catch (\Throwable $jxN74901) {
            $jcN74901 = \JR::caught($jxN74901);
            if (($jcN74901 instanceof \java\lang\Exception)) {
                $e = $jcN74901;
            $error = 'Failed to restore backup';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'restore()', $e);
            }
            return $error;
            } else {
                throw $jxN74901;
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
        } catch (\Throwable $jxN75380) {
            $jcN75380 = \JR::caught($jxN75380);
            if (($jcN75380 instanceof \java\lang\Exception)) {
                $e = $jcN75380;
            $error = 'Failed to make backup';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'backup()', $e);
            }
            return $error;
            } else {
                throw $jxN75380;
            }
        }
    }
}

\admin\taghelpers\PaymentGatewayHelper::jclinit();

