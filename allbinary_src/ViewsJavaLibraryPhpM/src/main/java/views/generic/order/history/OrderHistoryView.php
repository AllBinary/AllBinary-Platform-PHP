<?php
// Generated Code Do Not Modify
namespace views\generic\order\history;

class OrderHistoryView extends \views\business\context\modules\storefront\HttpStoreComponentView implements \org\allbinary\data\tree\dom\DomNodeInterface {
    public $logUtil = null;
    public $request = null;
    public $shipped = null;
    public $partiallyShipped = null;
    public $processing = null;
    public $preprocessing = null;
    public $cancelled = null;
    public static $jci_OrderHistoryView = false;

    public static function jclinit() {
        if (self::$jci_OrderHistoryView) {
            return;
        }
        self::$jci_OrderHistoryView = true;
    }

    public function initFields_OrderHistoryView() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_OrderHistoryView_1($transformInfoInterface) {
        $this->jinit_HttpStoreComponentView_1($transformInfoInterface);
        $this->initFields_OrderHistoryView();
        $this->request = $this->getPageContext_0()->getRequest_0();
        $this->preprocessing = $this->request->getParameter_1(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$PREPROCESSINGNAME);
        $this->shipped = $this->request->getParameter_1(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$SHIPPEDNAME);
        $this->partiallyShipped = $this->request->getParameter_1(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$PARTIALLYSHIPPEDNAME);
        $this->processing = $this->request->getParameter_1(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$PROCESSINGNAME);
        $this->cancelled = $this->request->getParameter_1(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$CANCELLEDNAME);
        return $this;
    }
    public function toXmlNode_1($document) {
        try {
            $node = $document->createElement_1(\org\allbinary\business\user\commerce\inventory\order\OrderData::$ORDERS);
            $orderHistoryEntity = (new \org\allbinary\data\tables\user\commerce\inventory\order\OrderHistoryEntity())->jinit_OrderHistoryEntity_0();
            $orderReviewVector = $orderHistoryEntity->getOrders_1($this->getWeblisketSession_0()->getUserName_0());
            $size = $orderReviewVector->size_0();
            $index = 0;
            for (; ($index < $size); $index = \JR::i32($index + 1)) {
                $orderHistory = $orderReviewVector->get_1($index);
                $orderHistoryNode = $orderHistory->toXmlNode_1($document);
                $orderNode = $document->createElement_1($orderHistory->getPaymentMethod_0());
                $node->appendChild_1($orderHistory->toXmlNode_1($document));
            }
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                $this->logUtil->putF_3('Attempt to View a users order history', $this, 'view');
            }
            $node->appendChild_1(\org\allbinary\data\tree\dom\ModDomHelper::createNameValueNodes_3($document, \org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$PREPROCESSINGNAME, \org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$PREPROCESSING));
            $node->appendChild_1(\org\allbinary\data\tree\dom\ModDomHelper::createNameValueNodes_3($document, \org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$PROCESSINGNAME, \org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$PROCESSING));
            $node->appendChild_1(\org\allbinary\data\tree\dom\ModDomHelper::createNameValueNodes_3($document, \org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$CANCELLEDNAME, \org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$CANCELLED));
            $node->appendChild_1(\org\allbinary\data\tree\dom\ModDomHelper::createNameValueNodes_3($document, \org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$PARTIALLYSHIPPEDNAME, \org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$PARTIALLYSHIPPED));
            $node->appendChild_1(\org\allbinary\data\tree\dom\ModDomHelper::createNameValueNodes_3($document, \org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$SHIPPEDNAME, \org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$SHIPPED));
            $node->appendChild_1(\org\allbinary\data\tree\dom\ModDomHelper::createNameValueNodes_3($document, \org\allbinary\globals\GLOBALS2::$VIEWNAME, \org\allbinary\globals\GLOBALS2::$VIEW));
            return $node;
        } catch (\Throwable $jxN76179) {
            $jcN76179 = \JR::caught($jxN76179);
            if (($jcN76179 instanceof \java\lang\Exception)) {
                $e = $jcN76179;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->XSLLOGGINGERROR)) {
                $this->logUtil->put_4($this->commonStrings->FAILURE, $this, 'toXmlNode', $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN76179;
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
        } catch (\Throwable $jxN77629) {
            $jcN77629 = \JR::caught($jxN77629);
            if (($jcN77629 instanceof \java\lang\Exception)) {
                $e = $jcN77629;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'view()', $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN77629;
            }
        }
    }
}

\views\generic\order\history\OrderHistoryView::jclinit();

