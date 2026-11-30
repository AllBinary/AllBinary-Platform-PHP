<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class QuoteHelper extends \admin\taghelpers\BasicTable {
    public $logUtil = null;
    public $abeClientInformation = null;
    public $weblisketSession = null;
    public $storeFrontInterface = null;
    public $portion = null;
    public static $jci_QuoteHelper = false;

    public static function jclinit() {
        if (self::$jci_QuoteHelper) {
            return;
        }
        self::$jci_QuoteHelper = true;
    }

    public function initFields_QuoteHelper() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->abeClientInformation = \org\allbinary\logic\system\security\licensing\ServiceClientInformationInterfaceFactory::getInstance_0();
        return $this;
    }
    public function jinit_QuoteHelper_2($hashMap, $pageContext) {
        $this->jinit_BasicTable_0();
        $this->initFields_QuoteHelper();
        $storeName = $hashMap->get_1(\org\allbinary\business\context\modules\storefront\StoreFrontData::getInstance_0()->NAME);
        if (($storeName !== null)) {
            $this->storeFrontInterface = \org\allbinary\business\context\modules\storefront\StoreFrontFactory::getInstance_1($storeName);
        } else {
            $this->storeFrontInterface = (new \org\allbinary\business\context\modules\storefront\StoreFront())->jinit_StoreFront_0();
        }
        $this->weblisketSession = (new \org\allbinary\logic\communication\http\request\session\WeblisketSession())->jinit_WeblisketSession_2($hashMap, $pageContext);
        $this->portion = (new \org\allbinary\business\installer\Portion())->jinit_Portion_1($hashMap);
        return $this;
    }
    public function emailUser_1($quoteRequest) {
        $user = \org\allbinary\data\tables\user\UserEntityFactory::getInstance_0()->getUser_1($quoteRequest->getUserName_0());
        $userEmailSubject = 'Quote Request Receipt';
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1('This is just a verification email. ');
        $stringBuffer->append_1('We usually respond to quote request within 24 hours.');
        $stringBuffer->append_1("\n\nThank You For Your Business.");
        $userEmailTextBody = $stringBuffer->toString_0();
        $basicEmailInfo = (new \org\allbinary\logic\communication\smtp\info\StoreEmailInfo())->jinit_StoreEmailInfo_3($this->storeFrontInterface, $userEmailSubject, $userEmailTextBody);
        $emailInfo = (new \org\allbinary\logic\communication\smtp\info\EmailInfo())->jinit_EmailInfo_1($basicEmailInfo);
        $userEmailEventHandler = \org\allbinary\logic\communication\smtp\event\handler\factory\UserEmailEventHandlerSingletons::getInstance_0()->getInstance_3($this->abeClientInformation, \org\allbinary\logic\communication\smtp\event\UserEmailEventNameData::$QUOTEREQUEST, $user);
        $userEmailEventHandler->receiveEmailInfo_2(\org\allbinary\logic\communication\smtp\event\UserEmailEventNameData::$QUOTEREQUEST, $emailInfo);
    }
    public function emailAdmins_1($quoteRequest) {
        $adminEmailSubject = 'Quote Request';
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1("\nUserName: ");
        $stringBuffer->append_1($quoteRequest->getUserName_0());
        $stringBuffer->append_1("\nProject Info: \n");
        $stringBuffer->append_1($quoteRequest->getProjectInfo_0());
        $stringBuffer->append_1("\nUser Comments: \n");
        $stringBuffer->append_1($quoteRequest->getUserComments_0());
        $stringBuffer->append_1("\nBudget: \n");
        $stringBuffer->append_1($quoteRequest->getBudget_0());
        $stringBuffer->append_1("\nTime Frame: \n");
        $stringBuffer->append_1($quoteRequest->getTimeFrame_0());
        $stringBuffer->append_1("\nComments: \n");
        $stringBuffer->append_1($quoteRequest->getComments_0());
        $adminEmailTextBody = $stringBuffer->toString_0();
        $basicEmailInfo = (new \org\allbinary\logic\communication\smtp\info\StoreEmailInfo())->jinit_StoreEmailInfo_3($this->storeFrontInterface, $adminEmailSubject, $adminEmailTextBody);
        $emailInfo = (new \org\allbinary\logic\communication\smtp\info\EmailInfo())->jinit_EmailInfo_1($basicEmailInfo);
        $storeAdminUserEmailEventHandler = \org\allbinary\logic\communication\smtp\event\handler\factory\AdminUserEmailEventHandlerSingletons::getInstance_0()->getInstance_2($this->abeClientInformation, \org\allbinary\logic\communication\smtp\event\UserEmailEventNameData::$QUOTEREQUEST);
        $adminUserEmailEventHandler = \org\allbinary\logic\communication\smtp\event\handler\factory\StoreAdminUserEmailEventHandlerSingletons::getInstance_0()->getInstance_3(\org\allbinary\logic\communication\smtp\event\UserEmailEventNameData::$QUOTEREQUEST, $this->abeClientInformation, $this->storeFrontInterface);
        $storeAdminUserEmailEventHandler->receiveEmailInfo_2(\org\allbinary\logic\communication\smtp\event\UserEmailEventNameData::$QUOTEREQUEST, $emailInfo);
        $adminUserEmailEventHandler->receiveEmailInfo_2(\org\allbinary\logic\communication\smtp\event\UserEmailEventNameData::$QUOTEREQUEST, $emailInfo);
    }
    public function email_0() {
        try {
            $quoteRequestEntity = \org\allbinary\data\tables\user\quoterequest\QuoteRequestEntityFactory::getInstance_0()->getQuoteRequestEntityInstance_0();
            $userName = $this->weblisketSession->getUserName_0();
            $vector = $quoteRequestEntity->getIds_1($userName);
            $id = 0;
            $size = $vector->size_0();
            $index = 0;
            for (; ($index < $size); $index = \JR::i32($index + 1)) {
                $nextId = \JN::intValue_0(($vector->get_1($index)));
                if (($id < $nextId)) {
                    $id = $nextId;
                }
            }
            $quoteRequest = $quoteRequestEntity->get_2($userName, $id);
            if (($quoteRequest !== null)) {
                $this->emailUser_1($quoteRequest);
                $this->emailAdmins_1($quoteRequest);
                return 'Thank You For Your Business.<p/>';
            } else {
                throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('No Quote Request'));
            }
        } catch (\Throwable $jxN79244) {
            $jcN79244 = \JR::caught($jxN79244);
            if (($jcN79244 instanceof \java\lang\Exception)) {
                $e = $jcN79244;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->EMAILLOGGINGERROR)) {
                $this->logUtil->put_4($this->commonStrings->FAILURE, $this, 'email', $e);
            }
            return 'Thank You For Your Business.<p>';
            } else {
                throw $jxN79244;
            }
        }
    }
    public function drop_0() {
        try {
            $success = \org\allbinary\data\tables\user\quoterequest\QuoteRequestEntityFactory::getInstance_0()->getQuoteRequestEntityInstance_0()->dropTable_0();
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, $this->commonStrings->DROP);
            }
            return $success;
        } catch (\Throwable $jxN80091) {
            $jcN80091 = \JR::caught($jxN80091);
            if (($jcN80091 instanceof \java\lang\Exception)) {
                $e = $jcN80091;
            $error = 'Failed to drop QuoteRequest table';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->DROP, $e);
            }
            return $error;
            } else {
                throw $jxN80091;
            }
        }
    }
    public function create_0() {
        try {
            $success = \org\allbinary\data\tables\user\quoterequest\QuoteRequestEntityFactory::getInstance_0()->getQuoteRequestEntityInstance_0()->createTable_0();
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'create()');
            }
            return $success;
        } catch (\Throwable $jxN80533) {
            $jcN80533 = \JR::caught($jxN80533);
            if (($jcN80533 instanceof \java\lang\Exception)) {
                $e = $jcN80533;
            $error = 'Failed to create new QuoteRequest table';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'create()', $e);
            }
            return $error;
            } else {
                throw $jxN80533;
            }
        }
    }
    public function restore_0() {
        try {
            $success = 'Restore Successful';
            $result = \org\allbinary\logic\communication\sql\AbSqlTableUtil::getInstance_0()->restoreTable_2(\org\allbinary\data\tables\user\quoterequest\QuoteRequestEntityFactory::getInstance_0()->getQuoteRequestEntityInstance_0(), $this->portion);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'restore()');
            }
            return $result;
        } catch (\Throwable $jxN80945) {
            $jcN80945 = \JR::caught($jxN80945);
            if (($jcN80945 instanceof \java\lang\Exception)) {
                $e = $jcN80945;
            $error = 'Failed to restore backup';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'restore()', $e);
            }
            return $error;
            } else {
                throw $jxN80945;
            }
        }
    }
    public function backup_0() {
        try {
            $success = 'Restore Successful';
            $result = \org\allbinary\logic\communication\sql\AbSqlTableUtil::getInstance_0()->backupTable_1(\org\allbinary\data\tables\user\quoterequest\QuoteRequestEntityFactory::getInstance_0()->getQuoteRequestEntityInstance_0());
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'backup()');
            }
            return $result;
        } catch (\Throwable $jxN81429) {
            $jcN81429 = \JR::caught($jxN81429);
            if (($jcN81429 instanceof \java\lang\Exception)) {
                $e = $jcN81429;
            $error = 'Failed to make backup';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'backup()', $e);
            }
            return $error;
            } else {
                throw $jxN81429;
            }
        }
    }
}

\admin\taghelpers\QuoteHelper::jclinit();

