<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\username;

class UserName extends \java\lang\Object_ {
    public $logUtil = null;
    public $userName = null;
    public static $jci_UserName = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_UserName) {
            return;
        }
        self::$jci_UserName = true;
        self::$instance = (new \org\allbinary\business\user\username\UserName())->jinit_UserName_0();
    }

    public function initFields_UserName() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_UserName_0() {
        $this->jinit_Object_0();
        $this->initFields_UserName();
        return $this;
    }
    public function jinit_UserName_1($hashMap) {
        $this->jinit_Object_0();
        $this->initFields_UserName();
        $this->userName = $hashMap->get_1(\org\allbinary\business\user\UserData::$USERNAME);
        return $this;
    }
    public function isValid_0() {
        try {
            return $this->isValid_1($this->userName);
        } catch (\Throwable $jxN69092) {
            $jcN69092 = \JR::caught($jxN69092);
            if (($jcN69092 instanceof \java\lang\Exception)) {
                $e = $jcN69092;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4('Failed to validate form', $this, 'isUserNameValid()', $e);
            }
            return false;
            } else {
                throw $jxN69092;
            }
        }
    }
    public function get_0() {
        return $this->userName;
    }
    public function isValid_1($aUserName) {
        $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        try {
            $booleanFactory = \org\allbinary\logic\java\bool\BooleanFactory::getInstance_0();
            $valid = $booleanFactory->TRUE;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VALIDATION)) {
                $this->logUtil->putF_3(('UserName: ' . \JR::s($aUserName)), $this, $commonStrings->IS_VALID);
            }
            if ((!\org\allbinary\logic\string\StringValidationUtil::getInstance_0()->isValidRequired_3($aUserName, 5, \org\allbinary\business\user\UserData::$MAXLEN))) {
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VALIDATION)) {
                    $this->logUtil->putF_3('UserName is invalid', $this, $commonStrings->IS_VALID);
                }
                $valid = $booleanFactory->FALSE;
            }
            return $valid;
        } catch (\Throwable $jxN69421) {
            $jcN69421 = \JR::caught($jxN69421);
            if (($jcN69421 instanceof \java\lang\Exception)) {
                $e = $jcN69421;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4('Failed to validate form', $this, $commonStrings->IS_VALID, $e);
            }
            return false;
            } else {
                throw $jxN69421;
            }
        }
    }
    public static function getValidationInfo_1($aUserName) {
        if ((!\org\allbinary\logic\string\StringValidationUtil::getInstance_0()->isValidRequired_3($aUserName, 5, \org\allbinary\business\user\UserData::$MAXLEN))) {
            return 'Please enter a User Name with more than 5 characters.<br/>';
        }
        return \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
    }
}

\org\allbinary\business\user\username\UserName::jclinit();

