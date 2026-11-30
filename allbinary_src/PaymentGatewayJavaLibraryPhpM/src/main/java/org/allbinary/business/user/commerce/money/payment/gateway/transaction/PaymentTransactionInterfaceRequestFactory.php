<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\commerce\money\payment\gateway\transaction;

class PaymentTransactionInterfaceRequestFactory extends \java\lang\Object_ {
    public $logUtil = null;
    public $commonStrings = null;
    public static $jci_PaymentTransactionInterfaceRequestFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_PaymentTransactionInterfaceRequestFactory) {
            return;
        }
        self::$jci_PaymentTransactionInterfaceRequestFactory = true;
        self::$instance = (new \org\allbinary\business\user\commerce\money\payment\gateway\transaction\PaymentTransactionInterfaceRequestFactory())->jinit_PaymentTransactionInterfaceRequestFactory_0();
    }

    public function initFields_PaymentTransactionInterfaceRequestFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_PaymentTransactionInterfaceRequestFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_PaymentTransactionInterfaceRequestFactory();
        return $this;
    }
    public function getInstance_1($transformInfoInterface) {
        try {
            $httpTransformInfoInterface = $transformInfoInterface;
            $pageContext = $httpTransformInfoInterface->getPageContext_0();
            $httpServletRequest = $pageContext->getRequest_0();
            $command = $httpServletRequest->getParameter_1(\org\allbinary\globals\GLOBALS2::$ADMINCOMMAND);
            if ((($command !== null) && (\JS::compareTo_1($command, \org\allbinary\globals\GLOBALS2::$AUTHORIZEFORMEVALBODYONERROR) == 0))) {
                return $this->generateFromTestData_1($transformInfoInterface);
            } else {
                $propertiesHashMap = $httpTransformInfoInterface->getPropertiesHashMap_0();
                $weblisketSession = (new \org\allbinary\logic\communication\http\request\session\WeblisketSession())->jinit_WeblisketSession_2($propertiesHashMap, $pageContext);
                $storeFrontInterface = \org\allbinary\business\context\modules\storefront\StoreFrontFactory::getInstance_1($weblisketSession->getStoreName_0());
                $order = $weblisketSession->getOrder_0();
                $orderId = $order->getId_0();
                $orderHistoryEntityInterface = \org\allbinary\data\tables\user\commerce\inventory\order\OrderHistoryEntityFactory::getInstance_0();
                $orderReview = $orderHistoryEntityInterface->getOrder_1($orderId);
                $orderPaymentInfo = $orderReview->getPaymentInfo_0();
                $orderPaymentInfo->setTransactionType_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\types\TransactionTypeFactory::getInstance_0()->SALE));
                $orderPaymentInfo->setTenderType_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\types\TenderTypeFactory::getInstance_0()->CREDITCARD));
                $orderReview->setPaymentInfo_1($orderPaymentInfo);
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->PAYMENT)) {
                    $this->logUtil->putF_3($orderReview->getId_0(), $this, 'getPaymentTransactionInterface()');
                }
                $paymentTransactionInterface = \org\allbinary\business\user\commerce\money\payment\gateway\transaction\PaymentTransactionInterfaceFactory::getInstance_0()->getInstance_1($orderReview);
                return $paymentTransactionInterface;
            }
        } catch (\Throwable $jxN75992) {
            $jcN75992 = \JR::caught($jxN75992);
            if (($jcN75992 instanceof \java\lang\Exception)) {
                $e = $jcN75992;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->PAYMENTERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'getPaymentTransactionInterface()', $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN75992;
            }
        }
    }
    public function generateFromTestData_1($transformInfoInterface) {
        try {
            $httpTransformInfoInterface = $transformInfoInterface;
            $propertiesHashMap = $httpTransformInfoInterface->getPropertiesHashMap_0();
            $pageContext = $httpTransformInfoInterface->getPageContext_0();
            $weblisketSession = (new \org\allbinary\logic\communication\http\request\session\WeblisketSession())->jinit_WeblisketSession_2($propertiesHashMap, $pageContext);
            $storeFrontInterface = \org\allbinary\business\context\modules\storefront\StoreFrontFactory::getInstance_1($weblisketSession->getStoreName_0());
            $httpServletRequest = $pageContext->getRequest_0();
            $gatewayName = $weblisketSession->getPaymentMethod_0();
            if (\org\allbinary\logic\string\StringValidationUtil::getInstance_0()->isEmpty_1($gatewayName)) {
                $gatewayName = $httpServletRequest->getParameter_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$NAME));
            }
            $transactionType = $httpServletRequest->getParameter_1(\org\allbinary\business\user\commerce\money\payment\PaymentData::$TRANSACTIONTYPE);
            $tenderType = $httpServletRequest->getParameter_1(\org\allbinary\business\user\commerce\money\payment\PaymentData::$TENDERTYPE);
            $payment = (new \org\allbinary\business\user\commerce\money\payment\Payment())->jinit_Payment_0();
            $payment->setTransactionType_1($transactionType);
            $payment->setTenderType_1($tenderType);
            $orderReview = (new \org\allbinary\business\user\commerce\inventory\order\OrderHistory())->jinit_OrderHistory_1((new \org\allbinary\business\user\commerce\inventory\basket\Basket())->jinit_Basket_0());
            $orderReview->setStoreName_1($storeFrontInterface->getName_0());
            $orderReview->setPaymentMethod_1($gatewayName);
            $orderReview->setUserName_1('testing');
            $orderId = $httpServletRequest->getParameter_1('orderNumber');
            if ((($orderId === null) || (\JS::compareTo_1($orderId, \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING) == 0))) {
                $orderId = (new \org\allbinary\data\generator\OrderIdGenerator())->jinit_OrderIdGenerator_0()->getNext_0();
                $orderReview->setId_1($orderId);
                $account = $httpServletRequest->getParameter_1('account');
                $expirationDate = $httpServletRequest->getParameter_1('expirationDate');
                $checkNumber = $httpServletRequest->getParameter_1('checkNumber');
                $driversLicense = $httpServletRequest->getParameter_1('driversLicense');
                $magneticInkCheckReader = $httpServletRequest->getParameter_1('magneticInkCheckReader');
                $aba = $httpServletRequest->getParameter_1('aba');
                $accountType = $httpServletRequest->getParameter_1('accountType');
                $name = $httpServletRequest->getParameter_1('name');
                $payment->setName_1($name);
                $payment->setNumber_1($account);
                $payment->setExpiration_1($expirationDate);
                $payment->setCheckNumber_1($checkNumber);
                $payment->setDriversLicense_1($driversLicense);
                $payment->setMagneticInkCheckReader_1($magneticInkCheckReader);
                $payment->setAba_1($aba);
                $payment->setAccountType_1($accountType);
                $street = $httpServletRequest->getParameter_1('street');
                $city = $httpServletRequest->getParameter_1('city');
                $state = $httpServletRequest->getParameter_1('state');
                $zip = $httpServletRequest->getParameter_1('zip');
                $streetAddress = (new \org\allbinary\business\user\address\StreetAddress())->jinit_StreetAddress_0();
                $streetAddress->setName_1($name);
                $streetAddress->setStreet_1($street);
                $streetAddress->setCity_1($city);
                $streetAddress->setState_1($state);
                $streetAddress->setCode_1($zip);
                $email = $httpServletRequest->getParameter_1('email');
                $amount = $httpServletRequest->getParameter_1('amount');
                $orderReview->setTotal_1((new \org\allbinary\business\user\commerce\money\Money())->jinit_Money_1($amount));
                $orderReview->setBillingAddress_1($streetAddress);
            } else {
                $orderReview->setId_1($orderId);
            }
            $orderReview->setPaymentInfo_1($payment);
            $paymentTransactionInterface = \org\allbinary\business\user\commerce\money\payment\gateway\transaction\PaymentTransactionInterfaceFactory::getInstance_0()->getInstance_1($orderReview);
            return $paymentTransactionInterface;
        } catch (\Throwable $jxN77269) {
            $jcN77269 = \JR::caught($jxN77269);
            if (($jcN77269 instanceof \java\lang\Exception)) {
                $e = $jcN77269;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->PAYMENTERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'generatePaymentTransactionInterfaceFromTestData()', $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN77269;
            }
        }
    }
}

\org\allbinary\business\user\commerce\money\payment\gateway\transaction\PaymentTransactionInterfaceRequestFactory::jclinit();

