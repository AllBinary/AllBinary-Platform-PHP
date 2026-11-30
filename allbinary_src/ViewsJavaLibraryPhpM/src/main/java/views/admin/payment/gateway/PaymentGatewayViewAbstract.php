<?php
// Generated Code Do Not Modify
namespace views\admin\payment\gateway;

class PaymentGatewayViewAbstract extends \org\allbinary\logic\visual\transform\info\TransformInfoHttpComposite {
    public $paymentGatewayPrimaryKey = null;
    public static $jci_PaymentGatewayViewAbstract = false;

    public static function jclinit() {
        if (self::$jci_PaymentGatewayViewAbstract) {
            return;
        }
        self::$jci_PaymentGatewayViewAbstract = true;
    }

    public function initFields_PaymentGatewayViewAbstract() {
        return $this;
    }
    public function jinit_PaymentGatewayViewAbstract_1($transformInfoInterface) {
        $this->jinit_TransformInfoHttpComposite_1($transformInfoInterface);
        $this->initFields_PaymentGatewayViewAbstract();
        $this->getFormData_1($this->getPageContext_0()->getRequest_0());
        return $this;
    }
    public function getFormData_1($request) {
        $storeName = $this->getWeblisketSession_0()->getStoreName_0();
        $gatewayName = $request->getParameter_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$NAME));
        $this->setPaymentGatewayPrimaryKey_1((new \org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayPrimaryKey())->jinit_PaymentGatewayPrimaryKey_2($storeName, $gatewayName));
    }
    public function getPaymentGatewayPrimaryKey_0() {
        return $this->paymentGatewayPrimaryKey;
    }
    public function setPaymentGatewayPrimaryKey_1($paymentGatewayPrimaryKey) {
        $this->paymentGatewayPrimaryKey = $paymentGatewayPrimaryKey;
    }
}

\views\admin\payment\gateway\PaymentGatewayViewAbstract::jclinit();

