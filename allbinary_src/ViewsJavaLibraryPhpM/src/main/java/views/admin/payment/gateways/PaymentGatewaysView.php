<?php
// Generated Code Do Not Modify
namespace views\admin\payment\gateways;

class PaymentGatewaysView extends \views\business\context\modules\storefront\HttpStoreComponentView implements \org\allbinary\data\tree\dom\DomNodeInterface {
    public $logUtil = null;
    public $paymentGatewayVector = null;
    public static $jci_PaymentGatewaysView = false;

    public static function jclinit() {
        if (self::$jci_PaymentGatewaysView) {
            return;
        }
        self::$jci_PaymentGatewaysView = true;
    }

    public function initFields_PaymentGatewaysView() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_PaymentGatewaysView_2($transformInfoInterface, $gatewayVector) {
        $this->jinit_HttpStoreComponentView_1($transformInfoInterface);
        $this->initFields_PaymentGatewaysView();
        $this->paymentGatewayVector = $gatewayVector;
        return $this;
    }
    public function toXmlNode_1($document) {
        try {
            $storeName = $this->getTransformInfoInterface_0()->getStoreName_0();
            $paymentGatewaysNode = $document->createElement_1(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewaysData::$NAME);
            $size = $this->paymentGatewayVector->size_0();
            $index = 0;
            for (; ($index < $size); $index = \JR::i32($index + 1)) {
                $paymentType = $this->paymentGatewayVector->get_1($index);
                $hashMap = $paymentType->toHashMap_0();
                $hashMap->put_2(\org\allbinary\business\entry\EntryData::getInstance_0()->DEFAULT, \org\allbinary\business\user\commerce\money\payment\types\PaymentTypeUtil::getInstance_0()->getDefault_1($storeName)->getBasicPaymentType_0()->getName_0());
                $paymentGatewayNode = \org\allbinary\data\tree\dom\ModDomHelper::createNodeWithValueNodes_3($document, \JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$NAME), $hashMap);
                $paymentGatewaysNode->appendChild_1($paymentGatewayNode);
            }
            return $paymentGatewaysNode;
        } catch (\Throwable $jxN71163) {
            $jcN71163 = \JR::caught($jxN71163);
            if (($jcN71163 instanceof \java\lang\Exception)) {
                $e = $jcN71163;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->XSLLOGGINGERROR)) {
                $this->logUtil->put_4($this->commonStrings->FAILURE, $this, 'toXmlNode', $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN71163;
            }
        }
    }
    public function addDomNodeInterfaces_0() {
        $this->addDomNodeInterface_1($this);
    }
    public function view_0() {
        try {
            $this->addDomNodeInterfaces_0();
            return parent::view_0();
        } catch (\Throwable $jxN72027) {
            $jcN72027 = \JR::caught($jxN72027);
            if (($jcN72027 instanceof \java\lang\Exception)) {
                $e = $jcN72027;
            $error = 'Failed to view payment gateways';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'view()', $e);
            }
            return $error;
            } else {
                throw $jxN72027;
            }
        }
    }
}

\views\admin\payment\gateways\PaymentGatewaysView::jclinit();

