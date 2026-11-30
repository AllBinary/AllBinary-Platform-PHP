<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\commerce\money\payment\gateway;

class PaymentGatewayPrimaryKey extends \java\lang\Object_ implements \java\io\Serializable {
    public $storeName = null;
    public $name = null;
    public static $jci_PaymentGatewayPrimaryKey = false;

    public static function jclinit() {
        if (self::$jci_PaymentGatewayPrimaryKey) {
            return;
        }
        self::$jci_PaymentGatewayPrimaryKey = true;
    }

    public function initFields_PaymentGatewayPrimaryKey() {
        return $this;
    }
    public function jinit_PaymentGatewayPrimaryKey_2($storeName, $gatewayName) {
        $this->jinit_Object_0();
        $this->initFields_PaymentGatewayPrimaryKey();
        $this->setStoreName_1($storeName);
        $this->setName_1($gatewayName);
        return $this;
    }
    public function getStoreName_0() {
        return $this->storeName;
    }
    public function setStoreName_1($storeName) {
        $this->storeName = $storeName;
    }
    public function getName_0() {
        return $this->name;
    }
    public function setName_1($name) {
        $this->name = $name;
    }
    public function toString_0() {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1(\JR::classOf('\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayPrimaryKey')->getName_0());
        $stringBuffer->append_1(\JR::classOf('\org\allbinary\business\context\modules\storefront\StoreFront')->getName_0());
        $stringBuffer->append_1(' =');
        $stringBuffer->append_1($this->getStoreName_0());
        $stringBuffer->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->SPACE);
        $stringBuffer->append_1(\JR::classOf('\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGateway')->getName_0());
        $stringBuffer->append_1('=');
        $stringBuffer->append_1($this->getName_0());
        return $stringBuffer->toString_0();
    }
}

\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayPrimaryKey::jclinit();

