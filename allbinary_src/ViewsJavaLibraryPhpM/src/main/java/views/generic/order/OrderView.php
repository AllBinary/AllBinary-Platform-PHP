<?php
// Generated Code Do Not Modify
namespace views\generic\order;

class OrderView extends \views\business\context\modules\storefront\HttpStoreComponentView implements \org\allbinary\data\tree\dom\DomNodeInterface {
    public $logUtil = null;
    public $request = null;
    public $order = null;
    public $orderHistory = null;
    public $basketReview = null;
    public static $jci_OrderView = false;

    public static function jclinit() {
        if (self::$jci_OrderView) {
            return;
        }
        self::$jci_OrderView = true;
    }

    public function initFields_OrderView() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_OrderView_1($transformInfoInterface) {
        $this->jinit_HttpStoreComponentView_1($transformInfoInterface);
        $this->initFields_OrderView();
        $this->request = $this->getPageContext_0()->getRequest_0();
        $this->getFormData_0();
        return $this;
    }
    public function getFormData_0() {
        $id = $this->request->getParameter_1(\org\allbinary\business\user\commerce\inventory\order\OrderData::$ID);
        if (($id === null)) {
            $id = $this->getWeblisketSession_0()->getOrder_0()->getId_0();
        }
        $this->order = (new \org\allbinary\business\user\commerce\inventory\order\Order())->jinit_Order_1((new \org\allbinary\business\user\commerce\inventory\basket\Basket())->jinit_Basket_0());
        $this->order->setId_1($id);
    }
    public function toXmlNode_1($document) {
        try {
            $orderHistoryNode = $this->orderHistory->toXmlNode_1($document);
            $node = $document->createElement_1($this->orderHistory->getPaymentMethod_0());
            $orderHistoryNode->appendChild_1($this->basketReview->toXmlNode_1($document));
            $node->appendChild_1($orderHistoryNode);
            return $node;
        } catch (\Throwable $jxN72671) {
            $jcN72671 = \JR::caught($jxN72671);
            if (($jcN72671 instanceof \java\lang\Exception)) {
                $e = $jcN72671;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->XSLLOGGINGERROR)) {
                $this->logUtil->put_4($this->commonStrings->FAILURE, $this, 'toXmlNode', $e);
            }
            return null;
            } else {
                throw $jxN72671;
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
        } catch (\Throwable $jxN73170) {
            $jcN73170 = \JR::caught($jxN73170);
            if (($jcN73170 instanceof \java\lang\Exception)) {
                $e = $jcN73170;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'view()', $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN73170;
            }
        }
    }
}

\views\generic\order\OrderView::jclinit();

