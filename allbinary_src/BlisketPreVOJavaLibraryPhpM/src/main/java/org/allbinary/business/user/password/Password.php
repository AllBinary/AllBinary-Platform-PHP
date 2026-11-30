<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\password;

class Password extends \java\lang\Object_ {
    public $logUtil = null;
    public $password = null;
    public static $jci_Password = false;

    public static function jclinit() {
        if (self::$jci_Password) {
            return;
        }
        self::$jci_Password = true;
    }

    public function initFields_Password() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_Password_1($password) {
        $this->jinit_Object_0();
        $this->initFields_Password();
        $this->password = $password;
        return $this;
    }
    public function set_1($value) {
        $this->password = $value;
    }
    public function get_0() {
        return $this->password;
    }
    public function isValid_0() {
        $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        try {
            $valid = true;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VALIDATION)) {
                $this->logUtil->putF_3(('Password: ' . \JR::s($this->password)), $this, $commonStrings->IS_VALID);
            }
            if ((!\org\allbinary\logic\string\StringValidationUtil::getInstance_0()->isValidRequired_3($this->password, 6, \org\allbinary\business\user\UserData::$MAXLEN))) {
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VALIDATION)) {
                    $this->logUtil->putF_3('Password is invalid', $this, $commonStrings->IS_VALID);
                }
                $valid = false;
            }
            return $valid;
        } catch (\Throwable $jxN70704) {
            $jcN70704 = \JR::caught($jxN70704);
            if (($jcN70704 instanceof \java\lang\Exception)) {
                $e = $jcN70704;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VALIDATIONERROR)) {
                $this->logUtil->put_4('Failed to validate form', 'Password', $commonStrings->IS_VALID, $e);
            }
            return false;
            } else {
                throw $jxN70704;
            }
        }
    }
    public function getValidationInfo_0() {
        if ((!\org\allbinary\logic\string\StringValidationUtil::getInstance_0()->isValidRequired_3($this->password, 6, \org\allbinary\business\user\UserData::$MAXLEN))) {
            return 'Please enter a Password with more than 6 characters.<br />';
        }
        $stringUtil = \org\allbinary\logic\string\StringUtil::getInstance_0();
        return $stringUtil->EMPTY_STRING;
    }
    public function toVector_1($secret) {
        $this->password = \org\allbinary\logic\string\StringUtil::getInstance_0()->getNonNull_1($this->password);
        $random = (new \java\util\Random())->jinit_Random_0()->nextInt_1(\org\allbinary\logic\control\crypt\SuperCrypt::$KEYMAX);
        $vector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $vector->add_1(\JN::toString_0(\JR::box('Integer', $random)));
        $vector->add_1($secret);
        $vector->add_1((new \org\allbinary\logic\control\crypt\SuperCrypt())->jinit_SuperCrypt_1($random)->encrypt_1($this->password));
        return $vector;
    }
    public function toHashMap_1($secret) {
        $this->password = \org\allbinary\logic\string\StringUtil::getInstance_0()->getNonNull_1($this->password);
        $values = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        $random = (new \java\util\Random())->jinit_Random_0()->nextInt_1(\org\allbinary\logic\control\crypt\SuperCrypt::$KEYMAX);
        $values->put_2(\org\allbinary\business\entry\EntryData::getInstance_0()->ENCRYPTION, \JN::toString_0(\JR::box('Integer', $random)));
        $values->put_2(\org\allbinary\business\user\UserData::$SECRET, $secret);
        $values->put_2(\org\allbinary\business\user\UserData::$PASSWORD, (new \org\allbinary\logic\control\crypt\SuperCrypt())->jinit_SuperCrypt_1($random)->encrypt_1($this->password));
        return $values;
    }
}

\org\allbinary\business\user\password\Password::jclinit();

