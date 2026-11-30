<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class OrderItemsRequestHelper extends \admin\taghelpers\TagHelper {
    public $logUtil = null;
    public $request = null;
    public $id = null;
    public $groupId = null;
    public $status = null;
    public static $jci_OrderItemsRequestHelper = false;

    public static function jclinit() {
        if (self::$jci_OrderItemsRequestHelper) {
            return;
        }
        self::$jci_OrderItemsRequestHelper = true;
    }

    public function initFields_OrderItemsRequestHelper() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_OrderItemsRequestHelper_2($hashMap, $pageContext) {
        $this->jinit_TagHelper_0();
        $this->initFields_OrderItemsRequestHelper();
        $this->request = $pageContext->getRequest_0();
        $this->getFormData_0();
        return $this;
    }
    public function getFormData_0() {
        $this->id = $this->request->getParameter_1(\org\allbinary\business\user\commerce\inventory\order\OrderData::$ID);
        $this->groupId = $this->request->getParameter_1(\org\allbinary\business\user\commerce\shipping\ShippingMethodData::$GROUP);
        $this->status = $this->request->getParameter_1(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$STATUS);
    }
    public function setOrderStatus_1($newStatus) {
        try {
            if (($newStatus === null)) {
                $newStatus = $this->status;
            }
            $success = ('Status successfully set to: ' . \JR::s($newStatus));
            \org\allbinary\data\tables\user\commerce\inventory\order\OrderItemsEntityFactory::getInstance_0()->setStatus_3($this->id, $this->groupId, $newStatus);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'setOrderStatus(newStatus)');
            }
            return $success;
        } catch (\Throwable $jxN69831) {
            $jcN69831 = \JR::caught($jxN69831);
            if (($jcN69831 instanceof \java\lang\Exception)) {
                $e = $jcN69831;
            $error = 'Failed to view order table';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'setOrderStatus(newStatus)', $e);
            }
            return $error;
            } else {
                throw $jxN69831;
            }
        }
    }
    public function setOrderStatus_0() {
        try {
            $success = ('Status successfully set to: ' . \JR::s($this->status));
            \org\allbinary\data\tables\user\commerce\inventory\order\OrderItemsEntityFactory::getInstance_0()->setStatus_3($this->id, $this->groupId, $this->status);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'setOrderStatus(newStatus)');
            }
            return $success;
        } catch (\Throwable $jxN70357) {
            $jcN70357 = \JR::caught($jxN70357);
            if (($jcN70357 instanceof \java\lang\Exception)) {
                $e = $jcN70357;
            $error = 'Failed to view order table';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'setOrderStatus(newStatus)', $e);
            }
            return $error;
            } else {
                throw $jxN70357;
            }
        }
    }
}

\admin\taghelpers\OrderItemsRequestHelper::jclinit();

