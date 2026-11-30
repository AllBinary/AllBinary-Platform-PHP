<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\commerce\money\payment\gateway\transaction;

class PaymentTransactionInterfaceFactory extends \java\lang\Object_ {
    public $logUtil = null;
    public static $jci_PaymentTransactionInterfaceFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_PaymentTransactionInterfaceFactory) {
            return;
        }
        self::$jci_PaymentTransactionInterfaceFactory = true;
        self::$instance = (new \org\allbinary\business\user\commerce\money\payment\gateway\transaction\PaymentTransactionInterfaceFactory())->jinit_PaymentTransactionInterfaceFactory_0();
    }

    public function initFields_PaymentTransactionInterfaceFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_PaymentTransactionInterfaceFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_PaymentTransactionInterfaceFactory();
        return $this;
    }
    public function getInstance_1($orderReview) {
        try {
            $gatewayName = $orderReview->getPaymentMethod_0();
            if (($gatewayName !== null)) {
                $paymentType = \org\allbinary\business\user\commerce\money\payment\types\PaymentTypeUtil::getInstance_0()->get_1($gatewayName);
                $paymentTransactionInterfaceFactoryInterface = $paymentType->getPaymentTransactionInterfaceFactoryInterface_0();
                $paymentTransactionInterface = $paymentTransactionInterfaceFactoryInterface->getInstance_1($orderReview);
                return $paymentTransactionInterface;
            }
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1((('Failed to create PaymentTransactionInterface: ' . 'GatewayName is: ') . \JR::s($gatewayName))));
        } catch (\Throwable $jxN70627) {
            $jcN70627 = \JR::caught($jxN70627);
            if (($jcN70627 instanceof \java\lang\Exception)) {
                $e = $jcN70627;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->PAYMENTERROR)) {
                $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
                $this->logUtil->put_4('Failed to generate test data', $this, $commonStrings->GET_INSTANCE, $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN70627;
            }
        }
    }
}

\org\allbinary\business\user\commerce\money\payment\gateway\transaction\PaymentTransactionInterfaceFactory::jclinit();

