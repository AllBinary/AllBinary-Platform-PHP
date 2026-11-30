<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\commerce\money\payment\gateway;

class PaymentGatewayMapping extends \java\lang\Object_ implements \org\allbinary\data\tables\TableMappingInterface {
    public $paymentGatewayInterface = null;
    public static $jci_PaymentGatewayMapping = false;

    public static function jclinit() {
        if (self::$jci_PaymentGatewayMapping) {
            return;
        }
        self::$jci_PaymentGatewayMapping = true;
    }

    public function initFields_PaymentGatewayMapping() {
        return $this;
    }
    public function jinit_PaymentGatewayMapping_1($paymentGatewayInterface) {
        $this->jinit_Object_0();
        $this->initFields_PaymentGatewayMapping();
        $this->paymentGatewayInterface = $paymentGatewayInterface;
        return $this;
    }
    public function toHashMap_0() {
        return $this->paymentGatewayInterface->toHashMap_1(false);
    }
    public function toVector_0() {
        return $this->paymentGatewayInterface->toVector_1(false);
    }
    public function getKey_0() {
        return $this->paymentGatewayInterface->getKey_0();
    }
}

\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayMapping::jclinit();

