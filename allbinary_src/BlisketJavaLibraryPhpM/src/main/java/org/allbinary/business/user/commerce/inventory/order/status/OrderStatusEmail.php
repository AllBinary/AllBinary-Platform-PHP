<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\commerce\inventory\order\status;

class OrderStatusEmail extends \java\lang\Object_ {
    public $logUtil = null;
    public $commonStrings = null;
    public $abeClientInformation = null;
    public $orderHistory = null;
    public $storeFrontInterface = null;
    public $user = null;
    public static $jci_OrderStatusEmail = false;

    public static function jclinit() {
        if (self::$jci_OrderStatusEmail) {
            return;
        }
        self::$jci_OrderStatusEmail = true;
    }

    public function initFields_OrderStatusEmail() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }
    public function jinit_OrderStatusEmail_2($abeClientInformation, $orderHistory) {
        $this->jinit_Object_0();
        $this->initFields_OrderStatusEmail();
        $this->abeClientInformation = $abeClientInformation;
        $this->orderHistory = $orderHistory;
        $storeName = $orderHistory->getStoreName_0();
        $this->storeFrontInterface = \org\allbinary\business\context\modules\storefront\StoreFrontFactory::getInstance_1($storeName);
        $this->user = \org\allbinary\data\tables\user\UserEntityFactory::getInstance_0()->getUser_1($orderHistory->getUserName_0());
        return $this;
    }
    public function process_0() {
        $this->notifyStoreAdmin_0();
        $this->notifyUser_0();
    }
    public function notifyStoreAdmin_0() {
        try {
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->EMAILLOGGING)) {
                $this->logUtil->putF_3('Order Email', $this, 'emailStoreAdmin');
            }
            $adminEmailSubject = (('Order ' . \JR::s($this->orderHistory->getStatus_0())) . ' Attempt');
            $adminEmailTextBody = ((('Order attempt: ' . \JR::s($this->orderHistory->getId_0())) . ' Preprocessing by: ') . \JR::s($this->user->getUserName_0()));
            $adminBasicEmailInfo = (new \org\allbinary\logic\communication\smtp\info\AdminEmailInfo())->jinit_AdminEmailInfo_2($adminEmailSubject, $adminEmailTextBody);
            $storeAdminBasicEmailInfo = (new \org\allbinary\logic\communication\smtp\info\StoreEmailInfo())->jinit_StoreEmailInfo_3($this->storeFrontInterface, $adminEmailSubject, $adminEmailTextBody);
            $storeAdminEmailInfo = (new \org\allbinary\logic\communication\smtp\info\EmailInfo())->jinit_EmailInfo_1($storeAdminBasicEmailInfo);
            $adminEmailInfo = (new \org\allbinary\logic\communication\smtp\info\EmailInfo())->jinit_EmailInfo_1($adminBasicEmailInfo);
            $userEmailEventNameData = \org\allbinary\logic\communication\smtp\event\UserEmailEventNameData::getInstance_1($this->orderHistory->getStatus_0());
            $adminUserEmailEventHandler = \org\allbinary\logic\communication\smtp\event\handler\factory\AdminUserEmailEventHandlerSingletons::getInstance_0()->getInstance_2($this->abeClientInformation, $userEmailEventNameData);
            $storeAdminUserEmailEventHandler = \org\allbinary\logic\communication\smtp\event\handler\factory\StoreAdminUserEmailEventHandlerSingletons::getInstance_0()->getInstance_3($userEmailEventNameData, $this->abeClientInformation, $this->storeFrontInterface);
            $storeAdminUserEmailEventHandler->receiveEmailInfo_2($userEmailEventNameData, $storeAdminEmailInfo);
            $adminUserEmailEventHandler->receiveEmailInfo_2($userEmailEventNameData, $adminEmailInfo);
        } catch (\Throwable $jxN74660) {
            $jcN74660 = \JR::caught($jxN74660);
            if (($jcN74660 instanceof \java\lang\Exception)) {
                $e = $jcN74660;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->EMAILLOGGINGERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'emailAdmin', $e);
            }
            } else {
                throw $jxN74660;
            }
        }
    }
    public function notifyUser_0() {
        try {
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->EMAILLOGGING)) {
                $this->logUtil->putF_3('Email User', $this, 'notifyUser()');
            }
            $subject = (('Order ' . \JR::s($this->orderHistory->getStatus_0())) . ' Attempt');
            $textBody = ((('Order attempt: ' . \JR::s($this->orderHistory->getId_0())) . ' Preprocessing by: ') . \JR::s($this->user->getUserName_0()));
            $basicEmailInfo = (new \org\allbinary\logic\communication\smtp\info\StoreEmailInfo())->jinit_StoreEmailInfo_3($this->storeFrontInterface, $subject, $textBody);
            $emailInfo = (new \org\allbinary\logic\communication\smtp\info\EmailInfo())->jinit_EmailInfo_1($basicEmailInfo);
            $userEmailEventNameData = \org\allbinary\logic\communication\smtp\event\UserEmailEventNameData::getInstance_1($this->orderHistory->getStatus_0());
            $userEmailEventHandler = \org\allbinary\logic\communication\smtp\event\handler\factory\UserEmailEventHandlerSingletons::getInstance_0()->getInstance_3($this->abeClientInformation, $userEmailEventNameData, $this->user);
            $userEmailEventHandler->receiveEmailInfo_2($userEmailEventNameData, $emailInfo);
        } catch (\Throwable $jxN75667) {
            $jcN75667 = \JR::caught($jxN75667);
            if (($jcN75667 instanceof \java\lang\Exception)) {
                $e = $jcN75667;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->EMAILLOGGINGERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'notifyUser', $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN75667;
            }
        }
    }
}

\org\allbinary\business\user\commerce\inventory\order\status\OrderStatusEmail::jclinit();

