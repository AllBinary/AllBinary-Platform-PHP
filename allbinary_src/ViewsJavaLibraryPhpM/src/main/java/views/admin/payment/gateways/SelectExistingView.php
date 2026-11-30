<?php
// Generated Code Do Not Modify
namespace views\admin\payment\gateways;

class SelectExistingView extends \views\admin\payment\gateway\PaymentGatewayViewAbstract {
    public $logUtil = null;
    public static $jci_SelectExistingView = false;

    public static function jclinit() {
        if (self::$jci_SelectExistingView) {
            return;
        }
        self::$jci_SelectExistingView = true;
    }

    public function initFields_SelectExistingView() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_SelectExistingView_1($transformInfoInterface) {
        $this->jinit_PaymentGatewayViewAbstract_1($transformInfoInterface);
        $this->initFields_SelectExistingView();
        return $this;
    }
    public function view_0() {
        try {
            $paymentGatewayEntityInterface = \org\allbinary\data\tables\user\commerce\money\payment\gateway\PaymentGatewayEntityFactory::getInstance_0();
            $existingGateways = $paymentGatewayEntityInterface->findPaymentTypeVectorByStore_1($this->getPaymentGatewayPrimaryKey_0()->getStoreName_0());
            return (new \views\admin\payment\gateways\PaymentGatewaysView())->jinit_PaymentGatewaysView_2($this->getTransformInfoInterface_0(), $existingGateways)->view_0();
        } catch (\Throwable $jxN70984) {
            $jcN70984 = \JR::caught($jxN70984);
            if (($jcN70984 instanceof \java\lang\Exception)) {
                $e = $jcN70984;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'view', $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN70984;
            }
        }
    }
}

\views\admin\payment\gateways\SelectExistingView::jclinit();

