<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\commerce\money\payment\gateway;

class PaymentGatewayEncryptedMapping extends \java\lang\Object_ implements \org\allbinary\data\tables\TableMappingInterface {
    public $paymentGatewayInterface = null;
    public static $jci_PaymentGatewayEncryptedMapping = false;

    public static function jclinit() {
        if (self::$jci_PaymentGatewayEncryptedMapping) {
            return;
        }
        self::$jci_PaymentGatewayEncryptedMapping = true;
    }

    public function initFields_PaymentGatewayEncryptedMapping() {
        return $this;
    }
    public function jinit_PaymentGatewayEncryptedMapping_1($paymentGatewayInterface) {
        $this->jinit_Object_0();
        $this->initFields_PaymentGatewayEncryptedMapping();
        $this->paymentGatewayInterface = $paymentGatewayInterface;
        return $this;
    }
    public function toHashMap_0() {
        return $this->paymentGatewayInterface->toHashMap_1(true);
    }
    public function toVector_0() {
        return $this->paymentGatewayInterface->toVector_1(true);
    }
    public function getKey_0() {
        return $this->paymentGatewayInterface->getKey_0();
    }
}

\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayEncryptedMapping::jclinit();

