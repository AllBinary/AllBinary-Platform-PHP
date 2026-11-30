<?php
// Generated Code Do Not Modify
namespace views\generic\order;

class ValidationView extends \views\generic\order\OrderView implements \org\allbinary\logic\control\validate\ValidationComponentInterface {
    public $logUtil = null;
    public static $jci_ValidationView = false;

    public static function jclinit() {
        if (self::$jci_ValidationView) {
            return;
        }
        self::$jci_ValidationView = true;
    }

    public function initFields_ValidationView() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_ValidationView_1($transformInfoInterface) {
        $this->jinit_OrderView_1($transformInfoInterface);
        $this->initFields_ValidationView();
        return $this;
    }
    public function isValid_0() {
        try {
            $valid = true;
            if ((\JR::same($this->order->isIdValid_0(), false))) {
                return false;
            } else {
                $this->orderHistory = \org\allbinary\business\user\commerce\inventory\order\OrderHistoryFactory::getInstance_1($this->order->getId_0());
                if ((($this->orderHistory === null) || (\JR::same($this->orderHistory->isValid_0(), false)))) {
                    return false;
                }
                $orderItems = (new \org\allbinary\data\tables\user\commerce\inventory\order\OrderItemsEntity())->jinit_OrderItemsEntity_0();
                $this->basketReview = $orderItems->getBasketReview_1($this->order->getId_0());
                if ((($this->basketReview === null) || (\JR::same($this->basketReview->isValid_0(), false)))) {
                    return false;
                }
            }
            return $valid;
        } catch (\Throwable $jxN74195) {
            $jcN74195 = \JR::caught($jxN74195);
            if (($jcN74195 instanceof \java\lang\Exception)) {
                $e = $jcN74195;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to validate form', $this, $this->commonStrings->IS_VALID, $e);
            }
            return false;
            } else {
                throw $jxN74195;
            }
        }
    }
    public function validationInfo_0() {
        try {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            if ((\JR::same($this->order->isIdValid_0(), false))) {
                $stringBuffer->append_1($this->order->getIdValidationInfo_0());
            } else {
                $this->orderHistory = \org\allbinary\business\user\commerce\inventory\order\OrderHistoryFactory::getInstance_1($this->order->getId_0());
                if ((($this->orderHistory === null) || (\JR::same($this->orderHistory->isValid_0(), false)))) {
                    $stringBuffer->append_1('Order History data error for: ');
                    $stringBuffer->append_1($this->order->getId_0());
                    $stringBuffer->append_1('<br />');
                }
                $orderItems = (new \org\allbinary\data\tables\user\commerce\inventory\order\OrderItemsEntity())->jinit_OrderItemsEntity_0();
                $this->basketReview = $orderItems->getBasketReview_1($this->order->getId_0());
                if (($this->basketReview === null)) {
                    $stringBuffer->append_1('Order Items data error - does not exist for: ');
                    $stringBuffer->append_1($this->order->getId_0());
                    $stringBuffer->append_1('<br />');
                } else if ((\JR::same($this->basketReview->isValid_0(), false))) {
                    $stringBuffer->append_1('Order Items data error - not valid for: ');
                    $stringBuffer->append_1($this->order->getId_0());
                    $stringBuffer->append_1('<br />');
                }
            }
            return $stringBuffer->toString_0();
        } catch (\Throwable $jxN74888) {
            $jcN74888 = \JR::caught($jxN74888);
            if (($jcN74888 instanceof \java\lang\Exception)) {
                $e = $jcN74888;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to generate validation error info', $this, 'validationInfo()', $e);
            }
            return 'Error Validating Form';
            } else {
                throw $jxN74888;
            }
        }
    }
    public function toValidationInfoDoc_0() {
        return null;
    }
    public function toValidationInfoNode_1($document) {
        return null;
    }
    public function getTransformInfoInterface_0() {
        return parent::getTransformInfoInterface_0();
    }
}

\views\generic\order\ValidationView::jclinit();

