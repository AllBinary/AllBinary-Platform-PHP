<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\commerce\money\payment\types;

class BasicPaymentTypeUtil extends \java\lang\Object_ {
    public $paymentTypeVector = null;
    public static $jci_BasicPaymentTypeUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_BasicPaymentTypeUtil) {
            return;
        }
        self::$jci_BasicPaymentTypeUtil = true;
        self::$instance = (new \org\allbinary\business\user\commerce\money\payment\types\BasicPaymentTypeUtil())->jinit_BasicPaymentTypeUtil_0();
    }

    public function initFields_BasicPaymentTypeUtil() {
        $this->paymentTypeVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $this;
    }
    
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_BasicPaymentTypeUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_BasicPaymentTypeUtil();
        return $this;
    }
    public function add_1($paymentType) {
        $this->paymentTypeVector->add_1($paymentType);
    }
    public function get_1($paymentTypeString) {
        $size = $this->paymentTypeVector->size_0();
        $i = 0;
        for (; ($i < $size); $i = \JR::i32($i + 1)) {
            $paymentType = $this->paymentTypeVector->get_1($i);
            if ((\JS::compareTo_1($paymentType->getName_0(), $paymentTypeString) == 0)) {
                return $paymentType;
            }
        }
        throw \JR::t((new \java\lang\Exception())->jinit_Exception_1(('Unknown PaymentType: ' . \JR::s($paymentTypeString))));
    }
    public function isContain_1($paymentType) {
        return $this->paymentTypeVector->contains_1($paymentType);
    }
    public function difference_1($a_PaymentTypeVector) {
        $diff = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $size = $this->paymentTypeVector->size_0();
        $i = 0;
        for (; ($i < $size); $i = \JR::i32($i + 1)) {
            $paymentType = $this->paymentTypeVector->get_1($i);
            if ((!$a_PaymentTypeVector->contains_1($paymentType))) {
                $diff->add_1($paymentType);
            }
        }
        return $diff;
    }
}

\org\allbinary\business\user\commerce\money\payment\types\BasicPaymentTypeUtil::jclinit();

