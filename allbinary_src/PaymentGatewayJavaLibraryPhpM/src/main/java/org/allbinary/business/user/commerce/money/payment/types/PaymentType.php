<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\commerce\money\payment\types;

class PaymentType extends \java\lang\Object_ {
    public $basicPaymentType = null;
    public $paymentTransactionInterfaceFactoryInterface = null;
    public $paymentProcessorInterfaceFactoryInterface = null;
    public static $jci_PaymentType = false;

    public static function jclinit() {
        if (self::$jci_PaymentType) {
            return;
        }
        self::$jci_PaymentType = true;
    }

    public function initFields_PaymentType() {
        return $this;
    }
    public function jinit_PaymentType_1($basicPaymentType) {
        $this->jinit_Object_0();
        $this->initFields_PaymentType();
        $this->basicPaymentType = $basicPaymentType;
        $this->paymentTransactionInterfaceFactoryInterface = null;
        $this->paymentProcessorInterfaceFactoryInterface = null;
        \org\allbinary\business\user\commerce\money\payment\types\PaymentTypeUtil::getInstance_0()->add_1($this);
        return $this;
    }
    public function jinit_PaymentType_3($basicPaymentType, $paymentTransactionInterfaceFactoryInterface, $paymentProcessorInterfaceFactoryInterface) {
        $this->jinit_Object_0();
        $this->initFields_PaymentType();
        $this->basicPaymentType = $basicPaymentType;
        $this->paymentTransactionInterfaceFactoryInterface = $paymentTransactionInterfaceFactoryInterface;
        $this->paymentProcessorInterfaceFactoryInterface = $paymentProcessorInterfaceFactoryInterface;
        \org\allbinary\business\user\commerce\money\payment\types\PaymentTypeUtil::getInstance_0()->add_1($this);
        return $this;
    }
    public function getPaymentTransactionInterfaceFactoryInterface_0() {
        if (($this->paymentTransactionInterfaceFactoryInterface === null)) {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('PaymentTransactionInterfaceFactoryInterface is Null'));
        }
        return $this->paymentTransactionInterfaceFactoryInterface;
    }
    public function getPaymentProcessorInterfaceFactoryInterface_0() {
        if (($this->paymentProcessorInterfaceFactoryInterface === null)) {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('PaymentProcessorInterfaceFactoryInterface is Null'));
        }
        return $this->paymentProcessorInterfaceFactoryInterface;
    }
    public function toVector_0() {
        $vector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $vector->addAllList_1($this->getBasicPaymentType_0()->toVector_0());
        if (($this->paymentTransactionInterfaceFactoryInterface !== null)) {
            $vector->add_1(\JR::getClass($this->paymentTransactionInterfaceFactoryInterface)->getName_0());
        }
        if (($this->paymentProcessorInterfaceFactoryInterface !== null)) {
            $vector->add_1(\JR::getClass($this->paymentProcessorInterfaceFactoryInterface)->getName_0());
        }
        return $vector;
    }
    public function toHashMap_0() {
        $hashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        $hashMap->putAll_1($this->getBasicPaymentType_0()->toHashMap_0());
        if (($this->paymentTransactionInterfaceFactoryInterface !== null)) {
            $hashMap->put_2(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$PAYMENTTRANSACTIONINTERFACEFACTORYINTERFACE), \JR::getClass($this->paymentTransactionInterfaceFactoryInterface)->getName_0());
        }
        if (($this->paymentProcessorInterfaceFactoryInterface !== null)) {
            $hashMap->put_2(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$PAYMENTPROCESSORINTERFACEFACTORYINTERFACE), \JR::getClass($this->paymentProcessorInterfaceFactoryInterface)->getName_0());
        }
        return $hashMap;
    }
    public function getBasicPaymentType_0() {
        return $this->basicPaymentType;
    }
}

\org\allbinary\business\user\commerce\money\payment\types\PaymentType::jclinit();

