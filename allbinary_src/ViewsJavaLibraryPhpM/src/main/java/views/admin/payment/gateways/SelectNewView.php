<?php
// Generated Code Do Not Modify
namespace views\admin\payment\gateways;

class SelectNewView extends \views\admin\payment\gateway\PaymentGatewayViewAbstract {
    public $logUtil = null;
    public static $jci_SelectNewView = false;

    public static function jclinit() {
        if (self::$jci_SelectNewView) {
            return;
        }
        self::$jci_SelectNewView = true;
    }

    public function initFields_SelectNewView() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_SelectNewView_1($transformInfoInterface) {
        $this->jinit_PaymentGatewayViewAbstract_1($transformInfoInterface);
        $this->initFields_SelectNewView();
        return $this;
    }
    public function view_0() {
        try {
            $paymentGatewayEntityInterface = \org\allbinary\data\tables\user\commerce\money\payment\gateway\PaymentGatewayEntityFactory::getInstance_0();
            $existingGateways = $paymentGatewayEntityInterface->findPaymentTypeVectorByStore_1($this->getPaymentGatewayPrimaryKey_0()->getStoreName_0());
            $allGatewaysLessExisting = \org\allbinary\business\user\commerce\money\payment\types\BasicPaymentTypeUtil::getInstance_0()->difference_1($existingGateways);
            return (new \views\admin\payment\gateways\PaymentGatewaysView())->jinit_PaymentGatewaysView_2($this->getTransformInfoInterface_0(), $allGatewaysLessExisting)->view_0();
        } catch (\Throwable $jxN71184) {
            $jcN71184 = \JR::caught($jxN71184);
            if (($jcN71184 instanceof \java\lang\Exception)) {
                $e = $jcN71184;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'view', $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN71184;
            }
        }
    }
}

\views\admin\payment\gateways\SelectNewView::jclinit();

