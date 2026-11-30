<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class OrderHelper extends \admin\taghelpers\TagHelper {
    public $logUtil = null;
    public $weblisketSession = null;
    public $storeFrontInterface = null;
    public $propertiesHashMap = null;
    public $pageContext = null;
    public $request = null;
    public static $jci_OrderHelper = false;

    public static function jclinit() {
        if (self::$jci_OrderHelper) {
            return;
        }
        self::$jci_OrderHelper = true;
    }

    public function initFields_OrderHelper() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_OrderHelper_2($propertiesHashMap, $pageContext) {
        $this->jinit_TagHelper_0();
        $this->initFields_OrderHelper();
        $this->propertiesHashMap = $propertiesHashMap;
        $this->pageContext = $pageContext;
        $this->request = $pageContext->getRequest_0();
        $storeName = $propertiesHashMap->get_1(\org\allbinary\business\context\modules\storefront\StoreFrontData::getInstance_0()->NAME);
        if ((!\org\allbinary\logic\string\StringValidationUtil::getInstance_0()->isEmpty_1($storeName))) {
            $this->storeFrontInterface = \org\allbinary\business\context\modules\storefront\StoreFrontFactory::getInstance_1($storeName);
        }
        $this->weblisketSession = (new \org\allbinary\logic\communication\http\request\session\WeblisketSession())->jinit_WeblisketSession_2($this->propertiesHashMap, $this->pageContext);
        return $this;
    }
    public function setPaymentGateway_0() {
        try {
            $paymentGatewayBoolean = false;
            $orderInterface = $this->weblisketSession->getOrder_0();
            $requestPaymentGateway = $this->request->getParameter_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$NAME));
            if ((!\org\allbinary\logic\string\StringValidationUtil::getInstance_0()->isEmpty_1($requestPaymentGateway))) {
                $this->weblisketSession->setPaymentMethod_1($requestPaymentGateway);
                $orderInterface->setPaymentMethod_1($requestPaymentGateway);
                $paymentGatewayBoolean = true;
            }
            $paymentGatewayEntityInterface = \org\allbinary\data\tables\user\commerce\money\payment\gateway\PaymentGatewayEntityFactory::getInstance_0();
            $paymentTypeVector = $paymentGatewayEntityInterface->findPaymentTypeVectorByStore_1($this->weblisketSession->getStoreName_0());
            if (($paymentTypeVector->size_0() == 1)) {
                $paymentType = $paymentTypeVector->get_1(0);
                $paymentGatewayInterface = $paymentGatewayEntityInterface->getPaymentGatewayInterface_2($this->weblisketSession->getStoreName_0(), $paymentType);
                $paymentGateway = $paymentGatewayInterface->getName_0();
                $this->weblisketSession->setPaymentMethod_1($paymentGateway);
                $orderInterface->setPaymentMethod_1($paymentGateway);
                $paymentGatewayBoolean = true;
            }
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
                $stringBuffer->append_1('Successfully set PaymentGateway Order: ');
                $stringBuffer->append_1($orderInterface->getId_0());
                $stringBuffer->append_1(' to: ');
                $stringBuffer->append_1($orderInterface->getPaymentMethod_0());
                $this->logUtil->putF_3($stringBuffer->toString_0(), $this, 'setPaymentGateway()');
            }
            return $paymentGatewayBoolean;
        } catch (\Throwable $jxN75911) {
            $jcN75911 = \JR::caught($jxN75911);
            if (($jcN75911 instanceof \java\lang\Exception)) {
                $e = $jcN75911;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
                $stringBuffer->append_1('Failed to set PaymentGateway for Order: ');
                try {
                    $orderInterface = $this->weblisketSession->getOrder_0();
                    if (($orderInterface !== null)) {
                        $stringBuffer->append_1($orderInterface->getId_0());
                        $stringBuffer->append_1(' to: ');
                        $stringBuffer->append_1($orderInterface->getPaymentMethod_0());
                    }
                } catch (\Throwable $jxN77125) {
                    $jcN77125 = \JR::caught($jxN77125);
                    if (($jcN77125 instanceof \java\lang\Exception)) {
                        $ex = $jcN77125;
                    $stringBuffer->append_1(' Exception Getting');
                    } else {
                        throw $jxN77125;
                    }
                }
                $this->logUtil->put_4($stringBuffer->toString_0(), $this, 'setPaymentGateway()', $e);
            }
            return false;
            } else {
                throw $jxN75911;
            }
        }
    }
    public function process_0() {
        try {
            $order = $this->weblisketSession->getOrder_0();
            $order->setStoreName_1($this->storeFrontInterface->getName_0());
            $result = \org\allbinary\business\user\commerce\inventory\order\OrderProcessorUtil::getInstance_0()->process_2($this->weblisketSession->getUserName_0(), $order);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3(('Successfully Processed Order: ' . \JR::s($result)), $this, 'processOrder()');
            }
            return $result;
        } catch (\Throwable $jxN77505) {
            $jcN77505 = \JR::caught($jxN77505);
            if (($jcN77505 instanceof \java\lang\Exception)) {
                $e = $jcN77505;
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $stringBuffer->append_1('Failed to Process Order: ');
            try {
                $stringBuffer->append_1($this->weblisketSession->getOrder_0()->getId_0());
            } catch (\Throwable $jxN77907) {
                $jcN77907 = \JR::caught($jxN77907);
                if (($jcN77907 instanceof \java\lang\Exception)) {
                    $ex = $jcN77907;
                $stringBuffer->append_1(' Exception Getting Id');
                } else {
                    throw $jxN77907;
                }
            }
            $error = $stringBuffer->toString_0();
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->PROCESS, $e);
            }
            return $error;
            } else {
                throw $jxN77505;
            }
        }
    }
}

\admin\taghelpers\OrderHelper::jclinit();

