<?php
// Generated Code Do Not Modify
namespace admin\tags;

class AuthenticationTag extends \tags\CustomTagSupport {
    public $logUtil = null;
    public $command = null;
    public $userName = null;
    public $password = null;
    public $newPassword = null;
    public $roles = null;
    public $propertiesHashMap = null;
    public static $jci_AuthenticationTag = false;

    public static function jclinit() {
        if (self::$jci_AuthenticationTag) {
            return;
        }
        self::$jci_AuthenticationTag = true;
    }

    public function initFields_AuthenticationTag() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_AuthenticationTag_0() {
        $this->jinit_CustomTagSupport_0();
        $this->initFields_AuthenticationTag();
        $stringUtil = \org\allbinary\logic\string\StringUtil::getInstance_0();
        $this->userName = $stringUtil->EMPTY_STRING;
        $this->password = $stringUtil->EMPTY_STRING;
        return $this;
    }
    public function setCommand_1($command) {
        $this->command = $command;
    }
    public function setUserName_1($userName) {
        $this->userName = $userName;
    }
    public function setPassword_1($value) {
        $this->password = $value;
    }
    public function setNewPassword_1($value) {
        $this->newPassword = $value;
    }
    public function setRoles_1($values) {
        $this->roles = $values;
    }
    public function changePassword_0() {
        try {
            $anyType = (new \admin\taghelpers\AuthenticationRequestHelperFactory())->jinit_AuthenticationRequestHelperFactory_0()->getInstance_2($this->propertiesHashMap, $this->pageContext);
            $addressHelperClass = \JR::getClass($anyType);
            $method = $addressHelperClass->getMethod_2('changePassword', null);
            $result = $method->invoke_2($anyType, null);
            return \JN::booleanValue_0($result);
        } catch (\Throwable $jxN72233) {
            $jcN72233 = \JR::caught($jxN72233);
            if (($jcN72233 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN72233;
            throw \JR::t($e);
            } else if (($jcN72233 instanceof \java\lang\Exception)) {
                $e = $jcN72233;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->JSPTAGERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'changePassword()', $e);
            }
            return false;
            } else {
                throw $jxN72233;
            }
        }
    }
    public function newPassword_0() {
        try {
            $anyType = (new \admin\taghelpers\AuthenticationRequestHelperFactory())->jinit_AuthenticationRequestHelperFactory_0()->getInstance_2($this->propertiesHashMap, $this->pageContext);
            $addressHelperClass = \JR::getClass($anyType);
            $method = $addressHelperClass->getMethod_2('newPassword', null);
            $result = $method->invoke_2($anyType, null);
            return \JN::booleanValue_0($result);
        } catch (\Throwable $jxN72740) {
            $jcN72740 = \JR::caught($jxN72740);
            if (($jcN72740 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN72740;
            throw \JR::t($e);
            } else if (($jcN72740 instanceof \java\lang\Exception)) {
                $e = $jcN72740;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->JSPTAGERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'newPassword()', $e);
            }
            return false;
            } else {
                throw $jxN72740;
            }
        }
    }
    public function invalidateSession_0() {
        try {
            $anyType = (new \admin\taghelpers\AuthenticationHelperFactory())->jinit_AuthenticationHelperFactory_0()->getInstance_2($this->propertiesHashMap, $this->pageContext);
            $addressHelperClass = \JR::getClass($anyType);
            $method = $addressHelperClass->getMethod_2('invalidateSession', null);
            $resultInteger = $method->invoke_2($anyType, null);
            return \JN::intValue_0($resultInteger);
        } catch (\Throwable $jxN73247) {
            $jcN73247 = \JR::caught($jxN73247);
            if (($jcN73247 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN73247;
            throw \JR::t($e);
            } else if (($jcN73247 instanceof \java\lang\Exception)) {
                $e = $jcN73247;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->JSPTAGERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'invalidateSession()', $e);
            }
            return \javax\servlet\jsp\tagext\TagSupport::$SKIP_BODY;
            } else {
                throw $jxN73247;
            }
        }
    }
    public function isSessionOld_0() {
        try {
            $anyType = (new \admin\taghelpers\AuthenticationHelperFactory())->jinit_AuthenticationHelperFactory_0()->getInstance_2($this->propertiesHashMap, $this->pageContext);
            $helperClass = \JR::getClass($anyType);
            $method = $helperClass->getMethod_2('isSessionOld', null);
            $resultBoolean = $method->invoke_2($anyType, null);
            return \JN::booleanValue_0($resultBoolean);
        } catch (\Throwable $jxN73766) {
            $jcN73766 = \JR::caught($jxN73766);
            if (($jcN73766 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN73766;
            throw \JR::t($e);
            } else if (($jcN73766 instanceof \java\lang\Exception)) {
                $e = $jcN73766;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->JSPTAGERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'isSessionOld()', $e);
            }
            return false;
            } else {
                throw $jxN73766;
            }
        }
    }
    public function isRoleValid_0() {
        try {
            $anyType = (new \admin\taghelpers\AuthenticationRequestHelperFactory())->jinit_AuthenticationRequestHelperFactory_0()->getInstance_2($this->propertiesHashMap, $this->pageContext);
            $addressHelperClass = \JR::getClass($anyType);
            $methodParams = \JR::arr([\JR::getClass($this->userName), \JR::getClass($this->password), \JR::getClass($this->roles)]);
            $method = $addressHelperClass->getMethod_2('isRoleValid', $methodParams);
            $methodArgs = \JR::arr([$this->userName, $this->password, $this->roles]);
            $resultBoolean = $method->invoke_2($anyType, $methodArgs);
            return \JN::booleanValue_0($resultBoolean);
        } catch (\Throwable $jxN74273) {
            $jcN74273 = \JR::caught($jxN74273);
            if (($jcN74273 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN74273;
            throw \JR::t($e);
            } else if (($jcN74273 instanceof \java\lang\Exception)) {
                $e = $jcN74273;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->JSPTAGERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'isRoleValid()', $e);
            }
            return false;
            } else {
                throw $jxN74273;
            }
        }
    }
    public function validRole_0() {
        try {
            $anyType = (new \admin\taghelpers\AuthenticationHelperFactory())->jinit_AuthenticationHelperFactory_0()->getInstance_2($this->propertiesHashMap, $this->pageContext);
            $addressHelperClass = \JR::getClass($anyType);
            $method = $addressHelperClass->getMethod_2('validRole', null);
            $result = $method->invoke_2($anyType, null);
            return $result;
        } catch (\Throwable $jxN74958) {
            $jcN74958 = \JR::caught($jxN74958);
            if (($jcN74958 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN74958;
            throw \JR::t($e);
            } else if (($jcN74958 instanceof \java\lang\Exception)) {
                $e = $jcN74958;
            $error = 'Failed to set valid role';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->JSPTAGERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'validRole()', $e);
            }
            return $error;
            } else {
                throw $jxN74958;
            }
        }
    }
    public function invalidRole_0() {
        try {
            $anyType = (new \admin\taghelpers\AuthenticationHelperFactory())->jinit_AuthenticationHelperFactory_0()->getInstance_2($this->propertiesHashMap, $this->pageContext);
            $addressHelperClass = \JR::getClass($anyType);
            $method = $addressHelperClass->getMethod_2('invalidRole', null);
            $result = $method->invoke_2($anyType, null);
            return $result;
        } catch (\Throwable $jxN75496) {
            $jcN75496 = \JR::caught($jxN75496);
            if (($jcN75496 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN75496;
            throw \JR::t($e);
            } else if (($jcN75496 instanceof \java\lang\Exception)) {
                $e = $jcN75496;
            $error = 'Failed to set role invalid';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->JSPTAGERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'invalidRole()', $e);
            }
            return $error;
            } else {
                throw $jxN75496;
            }
        }
    }
    public function isAuthenticationSessionValid_0() {
        try {
            $anyType = (new \admin\taghelpers\AuthenticationHelperFactory())->jinit_AuthenticationHelperFactory_0()->getInstance_2($this->propertiesHashMap, $this->pageContext);
            $addressHelperClass = \JR::getClass($anyType);
            $methodParams = \JR::arr([\JR::getClass($this->roles)]);
            $method = $addressHelperClass->getMethod_2('isAuthenticationSessionValid', $methodParams);
            $methodArgs = \JR::arr([$this->roles]);
            $resultBoolean = $method->invoke_2($anyType, $methodArgs);
            return \JN::booleanValue_0($resultBoolean);
        } catch (\Throwable $jxN76034) {
            $jcN76034 = \JR::caught($jxN76034);
            if (($jcN76034 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN76034;
            throw \JR::t($e);
            } else if (($jcN76034 instanceof \java\lang\Exception)) {
                $e = $jcN76034;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->JSPTAGERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'isAuthenticationSessionValid()', $e);
            }
            return false;
            } else {
                throw $jxN76034;
            }
        }
    }
    public function processIfNewLogin_0() {
        try {
            $anyType = (new \admin\taghelpers\AuthenticationHelperFactory())->jinit_AuthenticationHelperFactory_0()->getInstance_2($this->propertiesHashMap, $this->pageContext);
            $helperClass = \JR::getClass($anyType);
            $methodParams = \JR::arr([\JR::getClass($this->userName), \JR::getClass($this->password)]);
            $method = $helperClass->getMethod_2('processIfNewLogin', $methodParams);
            $methodArgs = \JR::arr([$this->userName, $this->password]);
            $resultBoolean = $method->invoke_2($anyType, $methodArgs);
            return \JN::booleanValue_0($resultBoolean);
        } catch (\Throwable $jxN76659) {
            $jcN76659 = \JR::caught($jxN76659);
            if (($jcN76659 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN76659;
            throw \JR::t($e);
            } else if (($jcN76659 instanceof \java\lang\Exception)) {
                $e = $jcN76659;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->JSPTAGERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'processIfNewLogin()', $e);
            }
            return false;
            } else {
                throw $jxN76659;
            }
        }
    }
    public function processInvalidation_0() {
        try {
            $anyType = (new \admin\taghelpers\AuthenticationHelperFactory())->jinit_AuthenticationHelperFactory_0()->getInstance_2($this->propertiesHashMap, $this->pageContext);
            $addressHelperClass = \JR::getClass($anyType);
            $method = $addressHelperClass->getMethod_2('processInvalidation', null);
            $resultBoolean = $method->invoke_2($anyType, null);
            return \JN::booleanValue_0($resultBoolean);
        } catch (\Throwable $jxN77314) {
            $jcN77314 = \JR::caught($jxN77314);
            if (($jcN77314 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN77314;
            throw \JR::t($e);
            } else if (($jcN77314 instanceof \java\lang\Exception)) {
                $e = $jcN77314;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->JSPTAGERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'isSetToInvalidate()', $e);
            }
            return false;
            } else {
                throw $jxN77314;
            }
        }
    }
    public function doStartTag_0() {
        try {
            $stringUtil = \org\allbinary\logic\string\StringUtil::getInstance_0();
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->JSPTAG)) {
                $request = $this->pageContext->getRequest_0();
                $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
                $stringBuffer->append_1(' Request URI: ');
                $stringBuffer->append_1($request->getRequestURI_0());
                $this->logUtil->putF_3($stringBuffer->toString_0(), $this, $this->tagStrings->DO_START_TAG);
            }
            if (($this->command !== null)) {
                $this->propertiesHashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
                if ((\JS::compareTo_1($this->command, \org\allbinary\globals\GLOBALS2::$NEWPASSWORD) == 0)) {
                    if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->JSPTAG)) {
                        $this->logUtil->putF_3('New Password', $this, $this->tagStrings->DO_START_TAG);
                    }
                    if ((!$this->newPassword_0())) {
                        $this->pageContext->getOut_0()->print_1('New Password Request Failed.<p/>');
                        return static::$EVAL_BODY_INCLUDE;
                    } else {
                        $this->pageContext->getOut_0()->print_1('New Password Was Sent.<p/>');
                        return static::$SKIP_BODY;
                    }
                } else if ((\JS::compareTo_1($this->command, \org\allbinary\globals\GLOBALS2::$CHANGEPASSWORD) == 0)) {
                    if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->JSPTAG)) {
                        $this->logUtil->putF_3('Change Password', $this, $this->tagStrings->DO_START_TAG);
                    }
                    if ((!$this->changePassword_0())) {
                        $this->pageContext->getOut_0()->print_1('Password Change Attempt Failed.<p/>');
                        return static::$EVAL_BODY_INCLUDE;
                    } else {
                        $this->pageContext->getOut_0()->print_1('Password Changed Successfully.<p/>');
                        return static::$SKIP_BODY;
                    }
                } else if ((\JS::compareTo_1($this->command, \org\allbinary\logic\communication\http\request\session\WeblisketSessionData::$INVALIDATESESSION) == 0)) {
                    if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->JSPTAG)) {
                        $this->logUtil->putF_3('INVALIDATESESSION', $this, $this->tagStrings->DO_START_TAG);
                    }
                    return $this->invalidateSession_0();
                } else {
                    if ($this->isSessionOld_0()) {
                        if ($this->processInvalidation_0()) {
                            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->JSPTAG)) {
                                $this->logUtil->putF_3('Processing Invalidation', $this, $this->tagStrings->DO_START_TAG);
                            }
                            $this->pageContext->getOut_0()->print_1('Please login again.<p>');
                            if ((\JS::compareTo_1($this->command, \org\allbinary\globals\GLOBALS2::$PROCESSBODYIFAUTHENTICATED) == 0)) {
                                return \javax\servlet\jsp\tagext\TagSupport::$SKIP_BODY;
                            } else {
                                return \javax\servlet\jsp\tagext\TagSupport::$EVAL_BODY_INCLUDE;
                            }
                        } else {
                            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->JSPTAG)) {
                                $this->logUtil->putF_3('Preparing session for invalidation', $this, $this->tagStrings->DO_START_TAG);
                            }
                            if ((\JS::compareTo_1($this->command, \org\allbinary\globals\GLOBALS2::$PROCESSBODYIFAUTHENTICATED) == 0)) {
                                return \javax\servlet\jsp\tagext\TagSupport::$SKIP_BODY;
                            } else {
                                return \javax\servlet\jsp\tagext\TagSupport::$EVAL_BODY_INCLUDE;
                            }
                        }
                    }
                    if ((((((($this->userName === null) || (\JS::compareTo_1($this->userName, $stringUtil->EMPTY_STRING) == 0))) && ((($this->password === null) || (\JS::compareTo_1($this->password, $stringUtil->EMPTY_STRING) == 0)))) && ($this->roles !== null)) && $this->isAuthenticationSessionValid_0())) {
                        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->JSPTAG)) {
                            $this->logUtil->putF_3('Authenticated session is valid', $this, $this->tagStrings->DO_START_TAG);
                        }
                        if ((\JS::compareTo_1($this->command, \org\allbinary\globals\GLOBALS2::$PROCESSBODYIFAUTHENTICATED) == 0)) {
                            return \javax\servlet\jsp\tagext\TagSupport::$EVAL_BODY_INCLUDE;
                        } else {
                            return \javax\servlet\jsp\tagext\TagSupport::$SKIP_BODY;
                        }
                    }
                    if (((($this->userName !== null) && ($this->password !== null)) && $this->processIfNewLogin_0())) {
                        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->JSPTAG)) {
                            $this->logUtil->putF_3('Processing new login.', $this, $this->tagStrings->DO_START_TAG);
                        }
                        if ($this->isRoleValid_0()) {
                            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->JSPTAG)) {
                                $this->logUtil->putF_3('Role is valid - Processing new login', $this, $this->tagStrings->DO_START_TAG);
                            }
                            $this->pageContext->getOut_0()->print_1($this->validRole_0());
                            if ((\JS::compareTo_1($this->command, \org\allbinary\globals\GLOBALS2::$PROCESSBODYIFAUTHENTICATED) == 0)) {
                                return static::$EVAL_BODY_INCLUDE;
                            } else {
                                return static::$SKIP_BODY;
                            }
                        } else {
                            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->JSPTAG)) {
                                $this->logUtil->putF_3('Role is not valid - Processing new login', $this, $this->tagStrings->DO_START_TAG);
                            }
                            $this->pageContext->getOut_0()->print_1($this->invalidRole_0());
                            if ((\JS::compareTo_1($this->command, \org\allbinary\globals\GLOBALS2::$PROCESSBODYIFAUTHENTICATED) == 0)) {
                                return static::$SKIP_BODY;
                            } else {
                                return static::$EVAL_BODY_INCLUDE;
                            }
                        }
                    } else {
                        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->JSPTAG)) {
                            $this->logUtil->putF_3('Invalid Login', $this, $this->tagStrings->DO_START_TAG);
                        }
                        if ((((($this->userName !== null) && (\JS::compareTo_1($this->userName, $stringUtil->EMPTY_STRING) != 0)) && ($this->password !== null)) && (\JS::compareTo_1($this->password, $stringUtil->EMPTY_STRING) != 0))) {
                            $this->pageContext->getOut_0()->print_1('Sorry your username and/or password is invalid.<p/>');
                        }
                    }
                    if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->JSPTAG)) {
                        $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('Major authentication error - userName: ')->append_1($this->userName)->append_1(' Password: ')->append_1($this->password)->append_1(' Command: ')->append_1($this->command)->toString_0(), $this, $this->tagStrings->DO_START_TAG);
                    }
                    if ((\JS::compareTo_1($this->command, \org\allbinary\globals\GLOBALS2::$PROCESSBODYIFAUTHENTICATED) == 0)) {
                        return \javax\servlet\jsp\tagext\TagSupport::$SKIP_BODY;
                    } else {
                        return \javax\servlet\jsp\tagext\TagSupport::$EVAL_BODY_INCLUDE;
                    }
                }
            }
            return static::$SKIP_BODY;
        } catch (\Throwable $jxN77821) {
            $jcN77821 = \JR::caught($jxN77821);
            if (($jcN77821 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN77821;
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendJspTagLicensingRedirect_2($this->pageContext, $e);
            return static::$SKIP_BODY;
            } else if (($jcN77821 instanceof \java\lang\Exception)) {
                $e = $jcN77821;
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendJspTagRedirect_2($this->pageContext, $e);
            return static::$SKIP_BODY;
            } else {
                throw $jxN77821;
            }
        }
    }
}

\admin\tags\AuthenticationTag::jclinit();

