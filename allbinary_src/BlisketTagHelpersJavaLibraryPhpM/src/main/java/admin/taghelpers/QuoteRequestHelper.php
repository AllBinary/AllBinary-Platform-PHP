<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class QuoteRequestHelper extends \admin\taghelpers\ModifyTable {
    public $logUtil = null;
    public $weblisketSession = null;
    public $storeFrontInterface = null;
    public $quoteRequest = null;
    public static $jci_QuoteRequestHelper = false;

    public static function jclinit() {
        if (self::$jci_QuoteRequestHelper) {
            return;
        }
        self::$jci_QuoteRequestHelper = true;
    }

    public function initFields_QuoteRequestHelper() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_QuoteRequestHelper_2($hashMap, $pageContext) {
        $this->jinit_ModifyTable_0();
        $this->initFields_QuoteRequestHelper();
        $request = $pageContext->getRequest_0();
        $this->weblisketSession = (new \org\allbinary\logic\communication\http\request\session\WeblisketSession())->jinit_WeblisketSession_2($hashMap, $pageContext);
        $this->quoteRequest = (new \org\allbinary\business\user\quoterequest\QuoteRequest())->jinit_QuoteRequest_2($this->weblisketSession->getUserName_0(), $request);
        $storeName = $hashMap->get_1(\org\allbinary\business\context\modules\storefront\StoreFrontData::getInstance_0()->NAME);
        if (($storeName !== null)) {
            $this->storeFrontInterface = \org\allbinary\business\context\modules\storefront\StoreFrontFactory::getInstance_1($storeName);
        }
        return $this;
    }
    public function isValid_0() {
        return $this->quoteRequest->isValid_0();
    }
    public function validationInfo_0() {
        return $this->quoteRequest->validationInfo_0();
    }
    public function insert_0() {
        try {
            $values = $this->quoteRequest->toVector_0();
            \org\allbinary\data\tables\user\quoterequest\QuoteRequestEntityFactory::getInstance_0()->getQuoteRequestEntityInstance_0()->insert_1($values);
            $success = 'New QuoteRequest Successfully added to the QuoteRequest Table';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'add()');
            }
            return $success;
        } catch (\Throwable $jxN72188) {
            $jcN72188 = \JR::caught($jxN72188);
            if (($jcN72188 instanceof \java\lang\Exception)) {
                $e = $jcN72188;
            $error = 'Failed to add QuoteRequest';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'add()', $e);
            }
            return $error;
            } else {
                throw $jxN72188;
            }
        }
    }
    public function update_0() {
        try {
            $values = $this->quoteRequest->toHashMap_0();
            \org\allbinary\data\tables\user\quoterequest\QuoteRequestEntityFactory::getInstance_0()->getQuoteRequestEntityInstance_0()->update_2($this->quoteRequest->getUserName_0(), $values);
            $success = 'New QuoteRequest Successfully updated';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'update()');
            }
            return $success;
        } catch (\Throwable $jxN72665) {
            $jcN72665 = \JR::caught($jxN72665);
            if (($jcN72665 instanceof \java\lang\Exception)) {
                $e = $jcN72665;
            $error = 'Failed to update QuoteRequest';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'update()', $e);
            }
            return $error;
            } else {
                throw $jxN72665;
            }
        }
    }
    public function delete_0() {
        return $this->commonStrings->NOT_IMPLEMENTED;
    }
}

\admin\taghelpers\QuoteRequestHelper::jclinit();

