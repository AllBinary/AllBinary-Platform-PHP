<?php
// Generated Code Do Not Modify
namespace views\admin\payment\gateway;

class PaymentGatewayComponent extends \views\business\context\modules\storefront\HttpStoreComponentView {
    public $logUtil = null;
    public $paymentGatewayInterface = null;
    public static $jci_PaymentGatewayComponent = false;

    public static function jclinit() {
        if (self::$jci_PaymentGatewayComponent) {
            return;
        }
        self::$jci_PaymentGatewayComponent = true;
    }

    public function initFields_PaymentGatewayComponent() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_PaymentGatewayComponent_2($transformInfoInterface, $paymentGatewayInterface) {
        $this->jinit_HttpStoreComponentView_1($transformInfoInterface);
        $this->initFields_PaymentGatewayComponent();
        $this->paymentGatewayInterface = $paymentGatewayInterface;
        return $this;
    }
    public function addDomNodeInterfaces_0() {
        $paymentType = \org\allbinary\business\user\commerce\money\payment\types\BasicPaymentTypeUtil::getInstance_0()->get_1($this->paymentGatewayInterface->getName_0());
        $paymentGatewayDomNodeFactoryInterface = $paymentType->getPaymentGatewayDomNodeFactoryInterface_0();
        $domNodeInterface = $paymentGatewayDomNodeFactoryInterface->getInstance_1($this->paymentGatewayInterface);
        $this->addDomNodeInterface_1($domNodeInterface);
    }
    public function view_0() {
        try {
            $this->addDomNodeInterfaces_0();
            return parent::view_0();
        } catch (\Throwable $jxN70676) {
            $jcN70676 = \JR::caught($jxN70676);
            if (($jcN70676 instanceof \java\lang\Exception)) {
                $e = $jcN70676;
            $error = 'Failed to view payment gateway';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'view()', $e);
            }
            return $error;
            } else {
                throw $jxN70676;
            }
        }
    }
}

\views\admin\payment\gateway\PaymentGatewayComponent::jclinit();

