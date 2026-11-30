<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\commerce\money\payment\gateway;

class PaymentGatewayPageData extends \java\lang\Object_ {
    public $MAKEPAYMENT = null;
    public $CHECKOUT = null;
    public $SHIPPING = null;
    public $SHIPPINGADDRESS = null;
    public $SHIPPINGADDRESSACTION = null;
    public $BILLINGADDRESS = null;
    public $PAYMENT = null;
    public $AUTHORIZE = null;
    public $FINISH = null;
    public static $jci_PaymentGatewayPageData = false;
    public static $EXTENSION = '.jsp';
    public static $NAME = null;
    public static $FORWARDMAKEPAYMENT = 'MakePayment.jsp';
    public static $PAYMENTOPTIONS = null;
    public static $STARTCHECKOUT = null;

    public static function jclinit() {
        if (self::$jci_PaymentGatewayPageData) {
            return;
        }
        self::$jci_PaymentGatewayPageData = true;
        self::$NAME = \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
        self::$PAYMENTOPTIONS = ('PaymentOptions' . \JR::s(self::$EXTENSION));
        self::$STARTCHECKOUT = ('StartCheckout' . \JR::s(self::$EXTENSION));
    }

    public function initFields_PaymentGatewayPageData() {
        return $this;
    }
    public function jinit_PaymentGatewayPageData_2($location, $paymentMethod) {
        $this->jinit_Object_0();
        $this->initFields_PaymentGatewayPageData();
        $paymentMethodString = (\JR::s(self::$NAME) . \JR::s($paymentMethod));
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($location);
        $stringBuffer->append_1('MakePayment');
        $stringBuffer->append_1(self::$EXTENSION);
        $this->MAKEPAYMENT = $stringBuffer->toString_0();
        $stringBuffer->delete_2(0, $stringBuffer->length_0());
        $stringBuffer->append_1($paymentMethodString);
        $stringBuffer->append_1('Checkout');
        $stringBuffer->append_1(self::$EXTENSION);
        $this->CHECKOUT = $stringBuffer->toString_0();
        $stringBuffer->delete_2(0, $stringBuffer->length_0());
        $stringBuffer->append_1($paymentMethodString);
        $stringBuffer->append_1('Shipping');
        $stringBuffer->append_1(self::$EXTENSION);
        $this->SHIPPING = $stringBuffer->toString_0();
        $stringBuffer->delete_2(0, $stringBuffer->length_0());
        $stringBuffer->append_1($paymentMethodString);
        $stringBuffer->append_1('ShippingAddress');
        $stringBuffer->append_1(self::$EXTENSION);
        $this->SHIPPINGADDRESS = $stringBuffer->toString_0();
        $stringBuffer->delete_2(0, $stringBuffer->length_0());
        $stringBuffer->append_1($paymentMethodString);
        $stringBuffer->append_1('ShippingAddressAction');
        $stringBuffer->append_1(self::$EXTENSION);
        $this->SHIPPINGADDRESSACTION = $stringBuffer->toString_0();
        $stringBuffer->delete_2(0, $stringBuffer->length_0());
        $stringBuffer->append_1($paymentMethodString);
        $stringBuffer->append_1('BillingAddress');
        $stringBuffer->append_1(self::$EXTENSION);
        $this->BILLINGADDRESS = $stringBuffer->toString_0();
        $stringBuffer->delete_2(0, $stringBuffer->length_0());
        $stringBuffer->append_1($paymentMethodString);
        $stringBuffer->append_1('Payment');
        $stringBuffer->append_1(self::$EXTENSION);
        $this->PAYMENT = $stringBuffer->toString_0();
        $stringBuffer->delete_2(0, $stringBuffer->length_0());
        $stringBuffer->append_1($paymentMethodString);
        $stringBuffer->append_1('Authorize');
        $stringBuffer->append_1(self::$EXTENSION);
        $this->AUTHORIZE = $stringBuffer->toString_0();
        $stringBuffer->delete_2(0, $stringBuffer->length_0());
        $stringBuffer->append_1($paymentMethodString);
        $stringBuffer->append_1('PaymentFinish');
        $stringBuffer->append_1(self::$EXTENSION);
        $this->FINISH = $stringBuffer->toString_0();
        return $this;
    }
}

\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayPageData::jclinit();

