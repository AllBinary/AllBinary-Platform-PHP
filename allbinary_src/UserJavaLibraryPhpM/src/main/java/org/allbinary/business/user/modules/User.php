<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\modules;

class User extends \java\lang\Object_ implements \org\allbinary\business\user\UserInterface {
    public $logUtil = null;
    public $userName = null;
    public $prefixName = null;
    public $firstName = null;
    public $lastName = null;
    public $middleName = null;
    public $suffixName = null;
    public $company = null;
    public $positionAtCompany = null;
    public $mainEmail = null;
    public $secondaryEmail = null;
    public $homePhone = null;
    public $cellPhone = null;
    public $workPhone = null;
    public $otherContact = null;
    public $electronicDevice = null;
    public $fax = null;
    public $role = null;
    public $encryption = null;
    public $secret = null;
    public $password = null;
    public $enable = null;
    public $permissions = null;
    public $userConfigurationInterface = null;
    public static $jci_User = false;

    public static function jclinit() {
        if (self::$jci_User) {
            return;
        }
        self::$jci_User = true;
    }

    public function initFields_User() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_User_0() {
        $this->jinit_Object_0();
        $this->initFields_User();
        $this->userConfigurationInterface = \org\allbinary\business\user\modules\configuration\UserConfigurationInterfaceFactory::getInstance_0();
        $this->password = (new \org\allbinary\business\user\password\Password())->jinit_Password_1(\org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
        return $this;
    }
    public function jinit_User_1_HttpServletRequest($request) {
        $this->jinit_Object_0();
        $this->initFields_User();
        $this->getFormData_1((new \org\allbinary\logic\communication\http\request\RequestParams())->jinit_RequestParams_1($request)->toHashMap_0());
        $this->userConfigurationInterface = \org\allbinary\business\user\modules\configuration\UserConfigurationInterfaceFactory::getInstance_1($this->getRole_0());
        return $this;
    }
    public function jinit_User_1_HashMap($userHashMap) {
        $this->jinit_Object_0();
        $this->initFields_User();
        $this->getFormData_1($userHashMap);
        $this->userConfigurationInterface = \org\allbinary\business\user\modules\configuration\UserConfigurationInterfaceFactory::getInstance_1($this->getRole_0());
        return $this;
    }
    public function getFormData_1($userHashMap) {
        $this->userName = (new \org\allbinary\business\user\username\UserName())->jinit_UserName_1($userHashMap)->get_0();
        $stringUtil = \org\allbinary\logic\string\StringUtil::getInstance_0();
        $passwordString = $stringUtil->getNonNull_1($userHashMap->get_1(\org\allbinary\business\user\UserData::$PASSWORD));
        $stringValidationUtil = \org\allbinary\logic\string\StringValidationUtil::getInstance_0();
        if (($stringValidationUtil->isEmpty_1($this->userName) && $stringValidationUtil->isEmpty_1($passwordString))) {
            $this->userName = $stringUtil->getNonNull_1($userHashMap->get_1(\org\allbinary\logic\communication\http\request\session\WeblisketSessionData::$REMOVABLEUSERNAME));
            $passwordString = $stringUtil->getNonNull_1($userHashMap->get_1(\org\allbinary\logic\communication\http\request\session\WeblisketSessionData::$REMOVABLEPASSWORD));
        }
        $encryption = $stringUtil->getNonNull_1($userHashMap->get_1(\org\allbinary\business\entry\EntryData::getInstance_0()->ENCRYPTION));
        $secret = $stringUtil->getNonNull_1($userHashMap->get_1(\org\allbinary\business\user\UserData::$SECRET));
        $this->password = (new \org\allbinary\business\user\password\Password())->jinit_Password_1($passwordString);
        $this->prefixName = $stringUtil->getNonNull_1($userHashMap->get_1(\org\allbinary\business\user\UserData::$PREFIXNAME));
        $this->firstName = $stringUtil->getNonNull_1($userHashMap->get_1(\org\allbinary\business\user\UserData::$FIRSTNAME));
        $this->lastName = $stringUtil->getNonNull_1($userHashMap->get_1(\org\allbinary\business\user\UserData::$LASTNAME));
        $this->middleName = $stringUtil->getNonNull_1($userHashMap->get_1(\org\allbinary\business\user\UserData::$MIDDLENAME));
        $this->suffixName = $stringUtil->getNonNull_1($userHashMap->get_1(\org\allbinary\business\user\UserData::$SUFFIXNAME));
        $this->company = $stringUtil->getNonNull_1($userHashMap->get_1(\org\allbinary\business\user\UserData::$COMPANY));
        $this->positionAtCompany = $stringUtil->getNonNull_1($userHashMap->get_1(\org\allbinary\business\user\UserData::$POSITIONATCOMPANY));
        $this->mainEmail = $stringUtil->getNonNull_1($userHashMap->get_1(\org\allbinary\business\user\UserData::$MAINEMAIL));
        $this->secondaryEmail = $stringUtil->getNonNull_1($userHashMap->get_1(\org\allbinary\business\user\UserData::$SECONDARYEMAIL));
        $this->homePhone = $stringUtil->getNonNull_1($userHashMap->get_1(\org\allbinary\business\user\UserData::$HOMEPHONE));
        $this->cellPhone = $stringUtil->getNonNull_1($userHashMap->get_1(\org\allbinary\business\user\UserData::$CELLPHONE));
        $this->workPhone = $stringUtil->getNonNull_1($userHashMap->get_1(\org\allbinary\business\user\UserData::$WORKPHONE));
        $this->otherContact = $stringUtil->getNonNull_1($userHashMap->get_1(\org\allbinary\business\user\UserData::$OTHERCONTACT));
        $this->electronicDevice = $stringUtil->getNonNull_1($userHashMap->get_1(\org\allbinary\business\user\UserData::$ELECTRONICDEVICE));
        $this->fax = $stringUtil->getNonNull_1($userHashMap->get_1(\org\allbinary\business\user\UserData::$FAX));
        $this->role = \org\allbinary\business\user\role\UserRoleB::getRole_1($userHashMap->get_1(\JS::toString_0(\org\allbinary\business\user\role\UserRoleData::$NAME)));
        $this->permissions = $stringUtil->getNonNull_1($userHashMap->get_1(\org\allbinary\business\user\UserData::$PERMISSIONS));
        if (((!$stringValidationUtil->isEmpty_1($this->permissions)) && (\JS::compareTo_1($this->permissions, \org\allbinary\business\context\modules\storefront\StoreFrontData::getInstance_0()->NAME) == 0))) {
            $this->permissions = $stringUtil->getNonNull_1($userHashMap->get_1(\org\allbinary\business\context\modules\storefront\StoreFrontData::getInstance_0()->NAME));
        } else if (($this->permissions === null)) {
            $this->permissions = 'No Permissions';
        }
        $this->enable = $stringUtil->getNonNull_1($userHashMap->get_1(\org\allbinary\business\entry\EntryData::getInstance_0()->ENABLE));
    }
    public function isValid_0() {
        try {
            $valid = true;
            if ((!\JV::booleanValue_0(\org\allbinary\business\user\username\UserName::getInstance_0()->isValid_1($this->userName)))) {
                $valid = false;
            }
            if ((!\JV::booleanValue_0($this->password->isValid_0()))) {
                $valid = false;
            }
            $stringValidationUtil = \org\allbinary\logic\string\StringValidationUtil::getInstance_0();
            if ((!$stringValidationUtil->isValidRequired_3($this->firstName, 1, \org\allbinary\business\user\UserData::$MAXLEN))) {
                $valid = false;
            }
            if ((!$stringValidationUtil->isValidRequired_3($this->lastName, 1, \org\allbinary\business\user\UserData::$MAXLEN))) {
                $valid = false;
            }
            if (((!$stringValidationUtil->isValidRequired_3($this->mainEmail, 1, \org\allbinary\business\user\UserData::$MAXLEN)) || (\JS::indexOf_1($this->mainEmail, '@') == -1))) {
                $valid = false;
            }
            return $valid;
        } catch (\Throwable $jxN79450) {
            $jcN79450 = \JR::caught($jxN79450);
            if (($jcN79450 instanceof \java\lang\Exception)) {
                $e = $jcN79450;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VALIDATIONERROR)) {
                $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
                $this->logUtil->put_4('Failed to validate form', $this, $commonStrings->IS_VALID, $e);
            }
            return false;
            } else {
                throw $jxN79450;
            }
        }
    }
    public function validationInfo_0() {
        try {
            $stringValidationUtil = \org\allbinary\logic\string\StringValidationUtil::getInstance_0();
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $stringBuffer->append_1(\org\allbinary\business\user\username\UserName::getValidationInfo_1($this->userName));
            $stringBuffer->append_1($this->password->getValidationInfo_0());
            if ((!$stringValidationUtil->isValidRequired_3($this->firstName, 1, \org\allbinary\business\user\UserData::$MAXLEN))) {
                $stringBuffer->append_1('Please enter a valid First Name.<br />');
            }
            if ((!$stringValidationUtil->isValidRequired_3($this->lastName, 1, \org\allbinary\business\user\UserData::$MAXLEN))) {
                $stringBuffer->append_1('Please enter a valid Last Name.<br />');
            }
            if (((!$stringValidationUtil->isValidRequired_3($this->mainEmail, 1, \org\allbinary\business\user\UserData::$MAXLEN)) || (\JS::indexOf_1($this->mainEmail, '@') == -1))) {
                $stringBuffer->append_1('Please enter a valid email address.<br />');
            }
            return $stringBuffer->toString_0();
        } catch (\Throwable $jxN80330) {
            $jcN80330 = \JR::caught($jxN80330);
            if (($jcN80330 instanceof \java\lang\Exception)) {
                $e = $jcN80330;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4('Failed to generate validation error info', $this, 'validationInfo()', $e);
            }
            return 'Error Validating Form';
            } else {
                throw $jxN80330;
            }
        }
    }
    public function setUserName_1($value) {
        $this->userName = $value;
    }
    public function setPrefixName_1($value) {
        $this->prefixName = $value;
    }
    public function setFirstName_1($value) {
        $this->firstName = $value;
    }
    public function setLastName_1($value) {
        $this->lastName = $value;
    }
    public function setMiddleName_1($value) {
        $this->middleName = $value;
    }
    public function setSuffixName_1($value) {
        $this->suffixName = $value;
    }
    public function setCompany_1($value) {
        $this->company = $value;
    }
    public function setPositionAtCompany_1($value) {
        $this->positionAtCompany = $value;
    }
    public function setMainEmail_1($value) {
        $this->mainEmail = $value;
    }
    public function setSecondaryEmail_1($value) {
        $this->secondaryEmail = $value;
    }
    public function setHomePhone_1($value) {
        $this->homePhone = $value;
    }
    public function setCellPhone_1($value) {
        $this->cellPhone = $value;
    }
    public function setWorkPhone_1($value) {
        $this->workPhone = $value;
    }
    public function setOtherContact_1($value) {
        $this->otherContact = $value;
    }
    public function setElectronicContact_1($value) {
        $this->electronicDevice = $value;
    }
    public function setFax_1($value) {
        $this->fax = $value;
    }
    public function setRole_1($role) {
        $this->role = $role;
    }
    public function setPermissions_1($value) {
        $this->permissions = $value;
    }
    public function setEncryption_1($value) {
        $this->encryption = $value;
    }
    public function setSecret_1($value) {
        $this->secret = $value;
    }
    public function setPassword_1($value) {
        $this->password->set_1($value);
    }
    public function enable_0() {
        $this->setEnable_1('Yes');
    }
    public function disable_0() {
        $this->setEnable_1('No');
    }
    public function setEnable_1($enable) {
        $this->enable = $enable;
    }
    public function getUserName_0() {
        return $this->userName;
    }
    public function getPrefixName_0() {
        return $this->prefixName;
    }
    public function getFirstName_0() {
        return $this->firstName;
    }
    public function getLastName_0() {
        return $this->lastName;
    }
    public function getMiddleName_0() {
        return $this->middleName;
    }
    public function getSuffixName_0() {
        return $this->suffixName;
    }
    public function getCompany_0() {
        return $this->company;
    }
    public function getPositionAtCompany_0() {
        return $this->positionAtCompany;
    }
    public function getMainEmail_0() {
        return $this->mainEmail;
    }
    public function getSecondaryEmail_0() {
        return $this->secondaryEmail;
    }
    public function getHomePhone_0() {
        return $this->homePhone;
    }
    public function getCellPhone_0() {
        return $this->cellPhone;
    }
    public function getWorkPhone_0() {
        return $this->workPhone;
    }
    public function getOtherContact_0() {
        return $this->otherContact;
    }
    public function getElectronicContact_0() {
        return $this->electronicDevice;
    }
    public function getFax_0() {
        return $this->fax;
    }
    public function getRole_0() {
        return $this->role;
    }
    public function getPermissions_0() {
        return $this->permissions;
    }
    public function getEncryption_0() {
        return $this->encryption;
    }
    public function getSecret_0() {
        return $this->secret;
    }
    public function getPassword_0() {
        return $this->password->get_0();
    }
    public function toVector_0() {
        $values = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $values->add_1($this->userName);
        $values->add_1($this->prefixName);
        $values->add_1($this->firstName);
        $values->add_1($this->lastName);
        $values->add_1($this->middleName);
        $values->add_1($this->suffixName);
        $values->add_1($this->company);
        $values->add_1($this->positionAtCompany);
        $values->add_1($this->mainEmail);
        $values->add_1($this->secondaryEmail);
        $values->add_1($this->homePhone);
        $values->add_1($this->cellPhone);
        $values->add_1($this->workPhone);
        $values->add_1($this->otherContact);
        $values->add_1($this->electronicDevice);
        $values->add_1($this->fax);
        $values->add_1($this->getRole_0()->toString_0());
        $userConfigurationDomDocumentMapping = (new \org\allbinary\business\user\modules\configuration\UserConfigurationDomDocumentMapping())->jinit_UserConfigurationDomDocumentMapping_1($this->getUserConfigurationInterface_0());
        $values->add_1($userConfigurationDomDocumentMapping->toDomDocumentString_0());
        $values->add_1($this->permissions);
        $values->addAllList_1($this->password->toVector_1($this->secret));
        $values->add_1($this->enable);
        $calendar = \java\util\Calendar::getInstance_0();
        $time = \JR::newString(\JN::toString_0(\JR::box('Long', $calendar->getTimeInMillis_0())));
        $values->add_1($time);
        $values->add_1($time);
        return $values;
    }
    public function toHashMap_0() {
        $values = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        $values->put_2(\org\allbinary\business\user\UserData::$USERNAME, $this->userName);
        $values->put_2(\org\allbinary\business\user\UserData::$PREFIXNAME, $this->prefixName);
        $values->put_2(\org\allbinary\business\user\UserData::$FIRSTNAME, $this->firstName);
        $values->put_2(\org\allbinary\business\user\UserData::$LASTNAME, $this->lastName);
        $values->put_2(\org\allbinary\business\user\UserData::$MIDDLENAME, $this->middleName);
        $values->put_2(\org\allbinary\business\user\UserData::$SUFFIXNAME, $this->suffixName);
        $values->put_2(\org\allbinary\business\user\UserData::$COMPANY, $this->company);
        $values->put_2(\org\allbinary\business\user\UserData::$POSITIONATCOMPANY, $this->positionAtCompany);
        $values->put_2(\org\allbinary\business\user\UserData::$MAINEMAIL, $this->mainEmail);
        $values->put_2(\org\allbinary\business\user\UserData::$SECONDARYEMAIL, $this->secondaryEmail);
        $values->put_2(\org\allbinary\business\user\UserData::$HOMEPHONE, $this->homePhone);
        $values->put_2(\org\allbinary\business\user\UserData::$CELLPHONE, $this->cellPhone);
        $values->put_2(\org\allbinary\business\user\UserData::$WORKPHONE, $this->workPhone);
        $values->put_2(\org\allbinary\business\user\UserData::$OTHERCONTACT, $this->otherContact);
        $values->put_2(\org\allbinary\business\user\UserData::$ELECTRONICDEVICE, $this->electronicDevice);
        $values->put_2(\org\allbinary\business\user\UserData::$FAX, $this->fax);
        if (($this->getRole_0() !== null)) {
            $values->put_2(\JS::toString_0(\org\allbinary\business\user\role\UserRoleData::$NAME), $this->getRole_0()->toString_0());
        }
        $userConfigurationDomDocumentMapping = (new \org\allbinary\business\user\modules\configuration\UserConfigurationDomDocumentMapping())->jinit_UserConfigurationDomDocumentMapping_1($this->getUserConfigurationInterface_0());
        $values->put_2(\org\allbinary\business\user\UserData::$CONFIGURATION, $userConfigurationDomDocumentMapping->toDomDocumentString_0());
        $values->put_2(\org\allbinary\business\user\UserData::$PERMISSIONS, $this->permissions);
        $values->putAll_1($this->password->toHashMap_1($this->secret));
        $values->put_2(\org\allbinary\business\entry\EntryData::getInstance_0()->ENABLE, $this->enable);
        $calendar = \java\util\Calendar::getInstance_0();
        $time = \JR::newString(\JN::toString_0(\JR::box('Long', $calendar->getTimeInMillis_0())));
        $values->put_2(\org\allbinary\business\entry\EntryData::getInstance_0()->LASTMODIFIED, $time);
        return $values;
    }
    public function toPasswordHashMap_0() {
        return $this->password->toHashMap_1($this->secret);
    }
    public function validateSession_1($weblisketSession) {
        $weblisketSession->setAuthenticated_0();
        $weblisketSession->setRole_1($this->getRole_0());
        $weblisketSession->setUserName_1($this->getUserName_0());
    }
    public function updateSession_1($weblisketSession) {
    }
    public function isSessionValid_0() {
        return true;
    }
    public function getKey_0() {
        return $this->userName;
    }
    public function toValidationInfoDoc_0() {
        return null;
    }
    public function toValidationInfoNode_1($document) {
        return null;
    }
    public function getUserConfigurationInterface_0() {
        return $this->userConfigurationInterface;
    }
    public function setUserConfigurationInterface_1($userConfigurationInterface) {
        $this->userConfigurationInterface = $userConfigurationInterface;
    }
    public function jinit_User_1($a1) {
        if (\JR::isA($a1, 'HttpServletRequest')) {
            return $this->jinit_User_1_HttpServletRequest($a1);
        }
        if (\JR::isA($a1, 'HashMap')) {
            return $this->jinit_User_1_HashMap($a1);
        }
        return $this->jinit_User_1_HttpServletRequest($a1);
    }
}

\org\allbinary\business\user\modules\User::jclinit();

