<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\quoterequest;

class QuoteRequest extends \java\lang\Object_ {
    public $logUtil = null;
    public $commonStrings = null;
    public $id = null;
    public $userName = null;
    public $projectInfo = null;
    public $userComments = null;
    public $budget = null;
    public $timeFrame = null;
    public $comments = null;
    public static $jci_QuoteRequest = false;

    public static function jclinit() {
        if (self::$jci_QuoteRequest) {
            return;
        }
        self::$jci_QuoteRequest = true;
    }

    public function initFields_QuoteRequest() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }
    public function jinit_QuoteRequest_2($userName, $request) {
        $this->jinit_Object_0();
        $this->initFields_QuoteRequest();
        $quoteRequestData = \org\allbinary\business\quoterequest\QuoteRequestData::getInstance_0();
        $this->id = (new \org\allbinary\data\generator\QuoteRequestIdGenerator())->jinit_QuoteRequestIdGenerator_0()->getNext_0();
        $this->setUserName_1($userName);
        $this->setProjectInfo_1($request->getParameter_1($quoteRequestData->PROJECT_INFO));
        $this->setUserComments_1($request->getParameter_1($quoteRequestData->CUSTOMER_COMMENTS));
        $this->setBudget_1($request->getParameter_1($quoteRequestData->BUDGET));
        $this->setTimeFrame_1($request->getParameter_1($quoteRequestData->TIMEFRAME));
        $this->setComments_1($request->getParameter_1($quoteRequestData->COMMENTS));
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPER)) {
            $this->logUtil->putF_3(('Created with: ' . \JR::str($this->toHashMap_0())), $this, $this->commonStrings->CONSTRUCTOR);
        }
        return $this;
    }
    public function jinit_QuoteRequest_1($hashMap) {
        $this->jinit_Object_0();
        $this->initFields_QuoteRequest();
        $quoteRequestData = \org\allbinary\business\quoterequest\QuoteRequestData::getInstance_0();
        $this->id = $hashMap->get_1($quoteRequestData->ID);
        $this->setUserName_1($hashMap->get_1(\org\allbinary\business\user\UserData::$USERNAME));
        $this->setProjectInfo_1($hashMap->get_1($quoteRequestData->PROJECT_INFO));
        $this->setUserComments_1($hashMap->get_1($quoteRequestData->CUSTOMER_COMMENTS));
        $this->setBudget_1($hashMap->get_1($quoteRequestData->BUDGET));
        $this->setTimeFrame_1($hashMap->get_1($quoteRequestData->TIMEFRAME));
        $this->setComments_1($hashMap->get_1($quoteRequestData->COMMENTS));
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPER)) {
            $this->logUtil->putF_3(('Created with: ' . \JR::str($this->toHashMap_0())), $this, $this->commonStrings->CONSTRUCTOR);
        }
        return $this;
    }
    public function isValid_0() {
        try {
            $valid = true;
            if (((($this->userName === null) || (\JS::length_0($this->userName) < 4)) || (\JS::length_0($this->userName) > 250))) {
                $valid = false;
            }
            if (((($this->projectInfo === null) || (\JS::length_0($this->projectInfo) < 0)) || (\JS::length_0($this->projectInfo) > \org\allbinary\logic\communication\sql\AbSqlData::$MAXBLOB))) {
                $valid = false;
            }
            if (((($this->userComments === null) || (\JS::length_0($this->userComments) < 0)) || (\JS::length_0($this->userComments) > \org\allbinary\logic\communication\sql\AbSqlData::$MAXBLOB))) {
                $valid = false;
            }
            if (((($this->budget === null) || (\JS::length_0($this->budget) < 0)) || (\JS::length_0($this->budget) > \org\allbinary\logic\communication\sql\AbSqlData::$MAXBLOB))) {
                $valid = false;
            }
            if (((($this->timeFrame === null) || (\JS::length_0($this->timeFrame) < 0)) || (\JS::length_0($this->timeFrame) > \org\allbinary\logic\communication\sql\AbSqlData::$MAXBLOB))) {
                $valid = false;
            }
            if (((($this->comments === null) || (\JS::length_0($this->comments) < 0)) || (\JS::length_0($this->comments) > \org\allbinary\logic\communication\sql\AbSqlData::$MAXBLOB))) {
                $valid = false;
            }
            return $valid;
        } catch (\Throwable $jxN73668) {
            $jcN73668 = \JR::caught($jxN73668);
            if (($jcN73668 instanceof \java\lang\Exception)) {
                $e = $jcN73668;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4('Failed to validate form', $this, $this->commonStrings->IS_VALID, $e);
            }
            return false;
            } else {
                throw $jxN73668;
            }
        }
    }
    public function validationInfo_0() {
        try {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            if (((($this->userName === null) || (\JS::length_0($this->userName) < 4)) || (\JS::length_0($this->userName) > 250))) {
                $stringBuffer->append_1('Please enter a User Name with more than 4 characters.<br>');
            }
            if (((($this->projectInfo === null) || (\JS::length_0($this->projectInfo) < 0)) || (\JS::length_0($this->projectInfo) > \org\allbinary\logic\communication\sql\AbSqlData::$MAXBLOB))) {
                $stringBuffer->append_1((('Please enter Project Info with less than ' . (\org\allbinary\logic\communication\sql\AbSqlData::$MAXBLOB)) . ' characters.<br>'));
            }
            if (((($this->userComments === null) || (\JS::length_0($this->userComments) < 0)) || (\JS::length_0($this->userComments) > \org\allbinary\logic\communication\sql\AbSqlData::$MAXBLOB))) {
                $stringBuffer->append_1((('Please enter User Comments with less than ' . (\org\allbinary\logic\communication\sql\AbSqlData::$MAXBLOB)) . ' characters.<br>'));
            }
            if (((($this->budget === null) || (\JS::length_0($this->budget) < 0)) || (\JS::length_0($this->budget) > \org\allbinary\logic\communication\sql\AbSqlData::$MAXBLOB))) {
                $stringBuffer->append_1((('Please enter Budget with less than ' . (\org\allbinary\logic\communication\sql\AbSqlData::$MAXBLOB)) . ' characters.<br>'));
            }
            if (((($this->timeFrame === null) || (\JS::length_0($this->timeFrame) < 0)) || (\JS::length_0($this->timeFrame) > \org\allbinary\logic\communication\sql\AbSqlData::$MAXBLOB))) {
                $stringBuffer->append_1((('Please enter time frame with less than ' . (\org\allbinary\logic\communication\sql\AbSqlData::$MAXBLOB)) . ' characters.<br>'));
            }
            if (((($this->comments === null) || (\JS::length_0($this->comments) < 0)) || (\JS::length_0($this->comments) > \org\allbinary\logic\communication\sql\AbSqlData::$MAXBLOB))) {
                $stringBuffer->append_1((('Please enter comments with less than ' . (\org\allbinary\logic\communication\sql\AbSqlData::$MAXBLOB)) . ' characters.<br>'));
            }
            return $stringBuffer->toString_0();
        } catch (\Throwable $jxN74772) {
            $jcN74772 = \JR::caught($jxN74772);
            if (($jcN74772 instanceof \java\lang\Exception)) {
                $e = $jcN74772;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4('Failed to generate validation error info', $this, 'validationInfo()', $e);
            }
            return 'Error Validating Form';
            } else {
                throw $jxN74772;
            }
        }
    }
    public function toVector_0() {
        $values = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $values->add_1($this->id);
        $values->add_1($this->userName);
        $values->add_1($this->projectInfo);
        $values->add_1($this->userComments);
        $values->add_1($this->budget);
        $values->add_1($this->timeFrame);
        $values->add_1($this->comments);
        $calendar = \java\util\Calendar::getInstance_0();
        $time = \JR::newString(\JN::toString_0(\JR::box('Long', $calendar->getTimeInMillis_0())));
        $values->add_1($time);
        $values->add_1($time);
        return $values;
    }
    public function toHashMap_0() {
        $quoteRequestData = \org\allbinary\business\quoterequest\QuoteRequestData::getInstance_0();
        $values = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        $values->put_2(\org\allbinary\business\user\UserData::$USERNAME, $this->userName);
        $values->put_2($quoteRequestData->PROJECT_INFO, $this->projectInfo);
        $values->put_2($quoteRequestData->CUSTOMER_COMMENTS, $this->userComments);
        $values->put_2($quoteRequestData->BUDGET, $this->budget);
        $values->put_2($quoteRequestData->TIMEFRAME, $this->timeFrame);
        $values->put_2($quoteRequestData->COMMENTS, $this->comments);
        $calendar = \java\util\Calendar::getInstance_0();
        $time = \JR::newString(\JN::toString_0(\JR::box('Long', $calendar->getTimeInMillis_0())));
        $values->put_2(\org\allbinary\business\entry\EntryData::getInstance_0()->LASTMODIFIED, $time);
        return $values;
    }
    public function setUserName_1($value) {
        $this->userName = $value;
    }
    public function setProjectInfo_1($value) {
        $this->projectInfo = $value;
    }
    public function setUserComments_1($value) {
        $this->userComments = $value;
    }
    public function setBudget_1($value) {
        $this->budget = $value;
    }
    public function setTimeFrame_1($value) {
        $this->timeFrame = $value;
    }
    public function setComments_1($value) {
        $this->comments = $value;
        $stringUtil = \org\allbinary\logic\string\StringUtil::getInstance_0();
        if (($this->comments === null)) {
            $this->comments = $stringUtil->EMPTY_STRING;
        }
    }
    public function getUserName_0() {
        return $this->userName;
    }
    public function getProjectInfo_0() {
        return $this->projectInfo;
    }
    public function getUserComments_0() {
        return $this->userComments;
    }
    public function getBudget_0() {
        return $this->budget;
    }
    public function getTimeFrame_0() {
        return $this->timeFrame;
    }
    public function getComments_0() {
        return $this->comments;
    }
}

\org\allbinary\business\user\quoterequest\QuoteRequest::jclinit();

