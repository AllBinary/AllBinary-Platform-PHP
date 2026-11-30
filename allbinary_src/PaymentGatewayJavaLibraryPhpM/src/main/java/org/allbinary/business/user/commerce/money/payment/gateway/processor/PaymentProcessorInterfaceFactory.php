<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\commerce\money\payment\gateway\processor;

class PaymentProcessorInterfaceFactory extends \java\lang\Object_ {
    public $logUtil = null;
    public static $jci_PaymentProcessorInterfaceFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_PaymentProcessorInterfaceFactory) {
            return;
        }
        self::$jci_PaymentProcessorInterfaceFactory = true;
        self::$instance = (new \org\allbinary\business\user\commerce\money\payment\gateway\processor\PaymentProcessorInterfaceFactory())->jinit_PaymentProcessorInterfaceFactory_0();
    }

    public function initFields_PaymentProcessorInterfaceFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_PaymentProcessorInterfaceFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_PaymentProcessorInterfaceFactory();
        return $this;
    }
    public function getInstance_1($transformInfoInterface) {
        try {
            $paymentTransactionInterface = \org\allbinary\business\user\commerce\money\payment\gateway\transaction\PaymentTransactionInterfaceRequestFactory::getInstance_0()->getInstance_1($transformInfoInterface);
            $gatewayName = $paymentTransactionInterface->getOrderHistory_0()->getPaymentMethod_0();
            if ((!\org\allbinary\logic\string\StringValidationUtil::getInstance_0()->isEmpty_1($gatewayName))) {
                $paymentType = \org\allbinary\business\user\commerce\money\payment\types\PaymentTypeUtil::getInstance_0()->get_1($gatewayName);
                $paymentProcessorInterfaceFactoryInterface = $paymentType->getPaymentProcessorInterfaceFactoryInterface_0();
                return $paymentProcessorInterfaceFactoryInterface->getInstance_2($transformInfoInterface, $paymentTransactionInterface);
            }
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Error Getting PaymentProcessorInterface'));
        } catch (\Throwable $jxN70679) {
            $jcN70679 = \JR::caught($jxN70679);
            if (($jcN70679 instanceof \java\lang\Exception)) {
                $e = $jcN70679;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->PAYMENTERROR)) {
                $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
                $this->logUtil->put_4($commonStrings->EXCEPTION, $this, $commonStrings->GET_INSTANCE, $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN70679;
            }
        }
    }
}

\org\allbinary\business\user\commerce\money\payment\gateway\processor\PaymentProcessorInterfaceFactory::jclinit();

