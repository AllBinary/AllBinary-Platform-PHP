<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class OrderHistoryRequestHelper extends \admin\taghelpers\TagHelper {
    public $logUtil = null;
    public $abeClientInformation = null;
    public $request = null;
    public $id = null;
    public $groupId = null;
    public $status = null;
    public static $jci_OrderHistoryRequestHelper = false;

    public static function jclinit() {
        if (self::$jci_OrderHistoryRequestHelper) {
            return;
        }
        self::$jci_OrderHistoryRequestHelper = true;
    }

    public function initFields_OrderHistoryRequestHelper() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->abeClientInformation = \org\allbinary\logic\system\security\licensing\ServiceClientInformationInterfaceFactory::getInstance_0();
        return $this;
    }
    public function jinit_OrderHistoryRequestHelper_2($hashMap, $pageContext) {
        $this->jinit_TagHelper_0();
        $this->initFields_OrderHistoryRequestHelper();
        $this->request = $pageContext->getRequest_0();
        $this->getFormData_0();
        return $this;
    }
    public function getFormData_0() {
        $this->id = $this->request->getParameter_1(\org\allbinary\business\user\commerce\inventory\order\OrderData::$ID);
        $this->groupId = $this->request->getParameter_1(\org\allbinary\business\user\commerce\shipping\ShippingMethodData::$GROUP);
        $this->status = $this->request->getParameter_1(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$STATUS);
    }
    public function setOrderStatus_0() {
        try {
            if ((\JS::compareTo_1($this->groupId, \org\allbinary\string\CommonPhoneStrings::getInstance_0()->ZERO) != 0)) {
                if (\org\allbinary\data\tables\user\commerce\inventory\order\OrderItemsEntityFactory::getInstance_0()->isEverythingShipped_1($this->id)) {
                    $this->status = \org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$SHIPPED;
                } else {
                    $this->status = \org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$PARTIALLYSHIPPED;
                }
            }
            $success = ('Status successfully set to: ' . \JR::s($this->status));
            \org\allbinary\data\tables\user\commerce\inventory\order\OrderHistoryEntityFactory::getInstance_0()->setStatus_2($this->id, $this->status);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3('Success', $this, 'setOrderStatus()');
            }
            return $success;
        } catch (\Throwable $jxN73749) {
            $jcN73749 = \JR::caught($jxN73749);
            if (($jcN73749 instanceof \java\lang\Exception)) {
                $e = $jcN73749;
            $error = 'Failed to set order status';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'setOrderStatus()', $e);
            }
            return $error;
            } else {
                throw $jxN73749;
            }
        }
    }
    public function setOrderStatus_1($newStatus) {
        try {
            if (($newStatus === null)) {
                $newStatus = $this->status;
            }
            $success = ('Status successfully set to: ' . \JR::s($newStatus));
            \org\allbinary\data\tables\user\commerce\inventory\order\OrderHistoryEntityFactory::getInstance_0()->setStatus_2($this->id, $newStatus);
            $orderHistory = \org\allbinary\data\tables\user\commerce\inventory\order\OrderHistoryEntityFactory::getInstance_0()->getOrder_1($this->id);
            (new \org\allbinary\business\user\commerce\inventory\order\status\OrderStatusEmail())->jinit_OrderStatusEmail_2($this->abeClientInformation, $orderHistory)->process_0();
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3('Success', $this, 'setOrderStatus()');
            }
            return $success;
        } catch (\Throwable $jxN74396) {
            $jcN74396 = \JR::caught($jxN74396);
            if (($jcN74396 instanceof \java\lang\Exception)) {
                $e = $jcN74396;
            $error = 'Failed to view order table';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'setOrderStatus(newStatus)', $e);
            }
            return $error;
            } else {
                throw $jxN74396;
            }
        }
    }
}

\admin\taghelpers\OrderHistoryRequestHelper::jclinit();

