<?php
// Generated Code Do Not Modify
namespace views\admin\orderhistory;

class UserNameOrderHistoryView extends \views\business\context\modules\storefront\HttpStoreComponentView implements \org\allbinary\logic\control\validate\ValidationComponentInterface, \org\allbinary\data\tree\dom\DomNodeInterface {
    public $logUtil = null;
    public $request = null;
    public $userName = null;
    public $shipped = null;
    public $partiallyShipped = null;
    public $processing = null;
    public $preprocessing = null;
    public $cancelled = null;
    public $ON = null;
    public static $jci_UserNameOrderHistoryView = false;

    public static function jclinit() {
        if (self::$jci_UserNameOrderHistoryView) {
            return;
        }
        self::$jci_UserNameOrderHistoryView = true;
    }

    public function initFields_UserNameOrderHistoryView() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->ON = 'on';
        return $this;
    }
    public function jinit_UserNameOrderHistoryView_1($transformInfoInterface) {
        $this->jinit_HttpStoreComponentView_1($transformInfoInterface);
        $this->initFields_UserNameOrderHistoryView();
        $this->request = $this->getPageContext_0()->getRequest_0();
        $this->userName = $this->request->getParameter_1(\org\allbinary\business\user\UserData::$USERNAME);
        $this->preprocessing = $this->request->getParameter_1(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$PREPROCESSINGNAME);
        $this->shipped = $this->request->getParameter_1(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$SHIPPEDNAME);
        $this->partiallyShipped = $this->request->getParameter_1(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$PARTIALLYSHIPPEDNAME);
        $this->processing = $this->request->getParameter_1(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$PROCESSINGNAME);
        $this->cancelled = $this->request->getParameter_1(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$CANCELLEDNAME);
        return $this;
    }
    public function addDomNodeInterfaces_0() {
        $this->addDomNodeInterface_1($this);
    }
    public function view_0() {
        try {
            $this->addDomNodeInterfaces_0();
            return parent::view_0();
        } catch (\Throwable $jxN76727) {
            $jcN76727 = \JR::caught($jxN76727);
            if (($jcN76727 instanceof \java\lang\Exception)) {
                $e = $jcN76727;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'view()', $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN76727;
            }
        }
    }
    public function toXmlNode_1($document) {
        try {
            $node = $document->createElement_1(\org\allbinary\business\user\commerce\inventory\order\OrderData::$ORDERS);
            $orderHistoryEntity = (new \org\allbinary\data\tables\user\commerce\inventory\order\OrderHistoryEntity())->jinit_OrderHistoryEntity_0();
            $orderReviewVector = $orderHistoryEntity->getOrders_1($this->userName);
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
        } catch (\Throwable $jxN76975) {
            $jcN76975 = \JR::caught($jxN76975);
            if (($jcN76975 instanceof \java\lang\Exception)) {
                $e = $jcN76975;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->XSLLOGGINGERROR)) {
                $this->logUtil->put_4($this->commonStrings->FAILURE, $this, 'toXmlNode', $e);
            }
            return null;
            } else {
                throw $jxN76975;
            }
        }
    }
    public function isValid_0() {
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
            $this->logUtil->putF_3('Started', $this, $this->commonStrings->IS_VALID);
        }
        if ((\JR::same(\org\allbinary\business\user\username\UserName::getInstance_0()->isValid_1($this->userName), true))) {
            return true;
        }
        return false;
    }
    public function toValidationInfoDoc_0() {
        return null;
    }
    public function toValidationInfoNode_1($document) {
        return null;
    }
    public function validationInfo_0() {
        if (($this->userName === null)) {
            return 'No User Name Specified<br />';
        }
        if ((\JR::same(\org\allbinary\business\user\username\UserName::getInstance_0()->isValid_1($this->userName), false))) {
            return 'Invalid User Name<br />';
        }
        return 'Unknown Error<br />';
    }
    public function getTransformInfoInterface_0() {
        return parent::getTransformInfoInterface_0();
    }
}

\views\admin\orderhistory\UserNameOrderHistoryView::jclinit();

