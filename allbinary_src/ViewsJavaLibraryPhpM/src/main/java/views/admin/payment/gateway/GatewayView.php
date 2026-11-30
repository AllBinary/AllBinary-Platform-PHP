<?php
// Generated Code Do Not Modify
namespace views\admin\payment\gateway;

class GatewayView extends \views\admin\payment\gateway\PaymentGatewayViewAbstract {
    public $logUtil = null;
    public static $jci_GatewayView = false;

    public static function jclinit() {
        if (self::$jci_GatewayView) {
            return;
        }
        self::$jci_GatewayView = true;
    }

    public function initFields_GatewayView() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_GatewayView_1($transformInfoInterface) {
        $this->jinit_PaymentGatewayViewAbstract_1($transformInfoInterface);
        $this->initFields_GatewayView();
        return $this;
    }
    public function getFormData_1($request) {
        parent::getFormData_1($request);
        if (\org\allbinary\logic\string\StringValidationUtil::getInstance_0()->isEmpty_1($this->getPaymentGatewayPrimaryKey_0()->getName_0())) {
            $this->getPaymentGatewayPrimaryKey_0()->setName_1($this->getWeblisketSession_0()->getPaymentMethod_0());
        }
    }
    public function view_0() {
        try {
            $paymentGatewayInterface = \org\allbinary\data\tables\user\commerce\money\payment\gateway\PaymentGatewayEntityFactory::getInstance_0()->getPaymentGatewayInterface_2($this->getPaymentGatewayPrimaryKey_0()->getStoreName_0(), \org\allbinary\business\user\commerce\money\payment\types\BasicPaymentTypeUtil::getInstance_0()->get_1($this->getPaymentGatewayPrimaryKey_0()->getName_0()));
            return (new \views\admin\payment\gateway\PaymentGatewayComponent())->jinit_PaymentGatewayComponent_2($this->getTransformInfoInterface_0(), $paymentGatewayInterface)->view_0();
        } catch (\Throwable $jxN71465) {
            $jcN71465 = \JR::caught($jxN71465);
            if (($jcN71465 instanceof \java\lang\Exception)) {
                $e = $jcN71465;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'edit()', $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN71465;
            }
        }
    }
}

\views\admin\payment\gateway\GatewayView::jclinit();

