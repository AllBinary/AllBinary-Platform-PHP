<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\smtp\event;

class UserEmailEventNameData extends \java\lang\Object_ {
    public $eventNameId = 0;
    public $eventHandlerName = null;
    public static $jci_UserEmailEventNameData = false;
    public static $userNameEvenNameHashMap = null;
    public static $nextId = 0;
    public static $INSTALLER = null;
    public static $EXCEPTION = null;
    public static $LOGGEDEXCEPTION = null;
    public static $ERROR = null;
    public static $OUTOFMEMORY = null;
    public static $ADMINGENERATINGSTATICPAGES = null;
    public static $STOREERROROCCURRED = null;
    public static $STOREOUTOFMEMORY = null;
    public static $STORECREATED = null;
    public static $STOREOPENED = null;
    public static $STORECLOSED = null;
    public static $STOREGENERATINGSTATICPAGES = null;
    public static $PRODUCTISOUT = null;
    public static $PRODUCTISAVAILABLE = null;
    public static $PRODUCTISOLD = null;
    public static $PRODUCTISONSALE = null;
    public static $PRODUCTSALEISOVER = null;
    public static $ORDERPREPROCESSING = null;
    public static $ORDERPROCESSING = null;
    public static $ORDERCANCELLED = null;
    public static $ORDERPARTIALLYSHIPPED = null;
    public static $ORDERSHIPPED = null;
    public static $QUOTEREQUEST = null;
    public static $NEWPASSWORD = null;

    public static function jclinit() {
        if (self::$jci_UserEmailEventNameData) {
            return;
        }
        self::$jci_UserEmailEventNameData = true;
        self::$userNameEvenNameHashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        self::$INSTALLER = (new \org\allbinary\logic\communication\smtp\event\UserEmailEventNameData())->jinit_UserEmailEventNameData_1('Installer');
        self::$EXCEPTION = (new \org\allbinary\logic\communication\smtp\event\UserEmailEventNameData())->jinit_UserEmailEventNameData_1('Exception');
        self::$LOGGEDEXCEPTION = (new \org\allbinary\logic\communication\smtp\event\UserEmailEventNameData())->jinit_UserEmailEventNameData_1('Logged Exception');
        self::$ERROR = (new \org\allbinary\logic\communication\smtp\event\UserEmailEventNameData())->jinit_UserEmailEventNameData_1('Error');
        self::$OUTOFMEMORY = (new \org\allbinary\logic\communication\smtp\event\UserEmailEventNameData())->jinit_UserEmailEventNameData_1('Out Of Memory Error');
        self::$ADMINGENERATINGSTATICPAGES = (new \org\allbinary\logic\communication\smtp\event\UserEmailEventNameData())->jinit_UserEmailEventNameData_1('Admin Generating Static Pages');
        self::$STOREERROROCCURRED = (new \org\allbinary\logic\communication\smtp\event\UserEmailEventNameData())->jinit_UserEmailEventNameData_1('Store Error Occurred');
        self::$STOREOUTOFMEMORY = (new \org\allbinary\logic\communication\smtp\event\UserEmailEventNameData())->jinit_UserEmailEventNameData_1('Store Out Of Memory Error');
        self::$STORECREATED = (new \org\allbinary\logic\communication\smtp\event\UserEmailEventNameData())->jinit_UserEmailEventNameData_1('Store Created');
        self::$STOREOPENED = (new \org\allbinary\logic\communication\smtp\event\UserEmailEventNameData())->jinit_UserEmailEventNameData_1('Store Opened');
        self::$STORECLOSED = (new \org\allbinary\logic\communication\smtp\event\UserEmailEventNameData())->jinit_UserEmailEventNameData_1('Store Closed');
        self::$STOREGENERATINGSTATICPAGES = (new \org\allbinary\logic\communication\smtp\event\UserEmailEventNameData())->jinit_UserEmailEventNameData_1('Store Generating Static Pages');
        self::$PRODUCTISOUT = (new \org\allbinary\logic\communication\smtp\event\UserEmailEventNameData())->jinit_UserEmailEventNameData_1('Product Is Out');
        self::$PRODUCTISAVAILABLE = (new \org\allbinary\logic\communication\smtp\event\UserEmailEventNameData())->jinit_UserEmailEventNameData_1('Product Is Available');
        self::$PRODUCTISOLD = (new \org\allbinary\logic\communication\smtp\event\UserEmailEventNameData())->jinit_UserEmailEventNameData_1('Product Is Old');
        self::$PRODUCTISONSALE = (new \org\allbinary\logic\communication\smtp\event\UserEmailEventNameData())->jinit_UserEmailEventNameData_1('Product Is On Sale');
        self::$PRODUCTSALEISOVER = (new \org\allbinary\logic\communication\smtp\event\UserEmailEventNameData())->jinit_UserEmailEventNameData_1('Product Sale Is Over');
        self::$ORDERPREPROCESSING = (new \org\allbinary\logic\communication\smtp\event\UserEmailEventNameData())->jinit_UserEmailEventNameData_1(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$PREPROCESSING);
        self::$ORDERPROCESSING = (new \org\allbinary\logic\communication\smtp\event\UserEmailEventNameData())->jinit_UserEmailEventNameData_1(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$PROCESSING);
        self::$ORDERCANCELLED = (new \org\allbinary\logic\communication\smtp\event\UserEmailEventNameData())->jinit_UserEmailEventNameData_1(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$CANCELLED);
        self::$ORDERPARTIALLYSHIPPED = (new \org\allbinary\logic\communication\smtp\event\UserEmailEventNameData())->jinit_UserEmailEventNameData_1(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$PARTIALLYSHIPPED);
        self::$ORDERSHIPPED = (new \org\allbinary\logic\communication\smtp\event\UserEmailEventNameData())->jinit_UserEmailEventNameData_1(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$SHIPPED);
        self::$QUOTEREQUEST = (new \org\allbinary\logic\communication\smtp\event\UserEmailEventNameData())->jinit_UserEmailEventNameData_1('Quote Request');
        self::$NEWPASSWORD = (new \org\allbinary\logic\communication\smtp\event\UserEmailEventNameData())->jinit_UserEmailEventNameData_1('New Password');
    }

    public function initFields_UserEmailEventNameData() {
        return $this;
    }
    public function jinit_UserEmailEventNameData_1($eventHandlerName) {
        $this->jinit_Object_0();
        $this->initFields_UserEmailEventNameData();
        $this->eventHandlerName = $eventHandlerName;
        $this->initNextId_0();
        self::$userNameEvenNameHashMap->put_2($this->eventHandlerName, $this);
        return $this;
    }
    public function initNextId_0() {
        $this->eventNameId = self::$nextId;
        self::$nextId = \JR::i32(self::$nextId + 1);
    }
    public function isEvent_1($userEmailEventNameString) {
        return self::$userNameEvenNameHashMap->containsKey_1($userEmailEventNameString);
    }
    public static function getInstance_1($userEmailEventNameString) {
        $userEmailEventNameData = self::$userNameEvenNameHashMap->get_1($userEmailEventNameString);
        if (($userEmailEventNameData === null)) {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_0());
        } else {
            return $userEmailEventNameData;
        }
    }
    public function toString_0() {
        return $this->eventHandlerName;
    }
}

\org\allbinary\logic\communication\smtp\event\UserEmailEventNameData::jclinit();

