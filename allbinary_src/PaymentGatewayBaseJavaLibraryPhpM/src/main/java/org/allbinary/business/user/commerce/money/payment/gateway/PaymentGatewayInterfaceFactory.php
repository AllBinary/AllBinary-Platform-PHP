<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\commerce\money\payment\gateway;

class PaymentGatewayInterfaceFactory extends \java\lang\Object_ implements \org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayInterfaceFactoryInterface {
    public $logUtil = null;
    public static $jci_PaymentGatewayInterfaceFactory = false;

    public static function jclinit() {
        if (self::$jci_PaymentGatewayInterfaceFactory) {
            return;
        }
        self::$jci_PaymentGatewayInterfaceFactory = true;
    }

    public function initFields_PaymentGatewayInterfaceFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_PaymentGatewayInterfaceFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_PaymentGatewayInterfaceFactory();
        return $this;
    }
    public function getInstance_1_HttpServletRequest($httpServletRequest) {
        $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        try {
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->PAYMENT)) {
                $this->logUtil->putF_3('Getting', $this, $commonStrings->GET_INSTANCE);
            }
            return $this->getInstance_1((new \org\allbinary\logic\communication\http\request\RequestParams())->jinit_RequestParams_1($httpServletRequest)->toHashMap_0());
        } catch (\Throwable $jxN70719) {
            $jcN70719 = \JR::caught($jxN70719);
            if (($jcN70719 instanceof \java\lang\Exception)) {
                $e = $jcN70719;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->PAYMENTERROR)) {
                $this->logUtil->put_4($commonStrings->EXCEPTION, $this, 'getInstance(HttpServletRequest)', $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN70719;
            }
        }
    }
    public function getInstance_1_BasicPaymentType($paymentType) {
        $hashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        $hashMap->put_2(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$NAME), $paymentType->getName_0());
        return $this->getInstance_1($hashMap);
    }
    public function getInstance_1_HashMap($hashMap) {
        $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        try {
            $gatewayName = $hashMap->get_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$NAME));
            $paymentType = \org\allbinary\business\user\commerce\money\payment\types\BasicPaymentTypeUtil::getInstance_0()->get_1($gatewayName);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->PAYMENT)) {
                $this->logUtil->putF_3(((('Getting PaymentGatewayInterface for PaymentType: ' . \JR::s($paymentType->getName_0())) . ' with: ') . \JR::str($hashMap)), $this, $commonStrings->GET_INSTANCE);
            }
            $paymentGatewayInterfaceFactoryInterface = $paymentType->getPaymentGatewayInterfaceFactoryInterface_0();
            return $paymentGatewayInterfaceFactoryInterface->getInstance_1($hashMap);
        } catch (\Throwable $jxN71366) {
            $jcN71366 = \JR::caught($jxN71366);
            if (($jcN71366 instanceof \java\lang\Exception)) {
                $e = $jcN71366;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->PAYMENTERROR)) {
                $this->logUtil->put_4($commonStrings->EXCEPTION, $this, $commonStrings->GET_INSTANCE, $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN71366;
            }
        }
    }
    public function getInstance_1($a1) {
        if (\JR::isA($a1, 'HttpServletRequest')) {
            return $this->getInstance_1_HttpServletRequest($a1);
        }
        if (\JR::isA($a1, 'BasicPaymentType')) {
            return $this->getInstance_1_BasicPaymentType($a1);
        }
        if (\JR::isA($a1, 'HashMap')) {
            return $this->getInstance_1_HashMap($a1);
        }
        return $this->getInstance_1_HttpServletRequest($a1);
    }
}

\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayInterfaceFactory::jclinit();

