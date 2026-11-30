<?php
// Generated Code Do Not Modify
namespace admin\tags;

class FileAuthenticationTag extends \tags\CustomTagSupport {
    public $logUtil = null;
    public $attemptsInteger = null;
    public $weblisketSession = null;
    public $request = null;
    public $command = null;
    public $userName = null;
    public $password = null;
    public $newPassword = null;
    public $authenticated = null;
    public $sessionUserName = null;
    public $role = null;
    public $timeout = null;
    public $roles = null;
    public static $jci_FileAuthenticationTag = false;

    public static function jclinit() {
        if (self::$jci_FileAuthenticationTag) {
            return;
        }
        self::$jci_FileAuthenticationTag = true;
    }

    public function initFields_FileAuthenticationTag() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_FileAuthenticationTag_0() {
        $this->jinit_CustomTagSupport_0();
        $this->initFields_FileAuthenticationTag();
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
    public function makeSessionValid_2($storedRole, $userName) {
        $this->weblisketSession->setAuthenticated_0();
        $this->weblisketSession->setRole_1($storedRole);
        $this->weblisketSession->setUserName_1($userName);
        $this->request->removeAttribute_1(\org\allbinary\logic\communication\http\request\session\WeblisketSessionData::$REMOVABLEUSERNAME);
        $this->request->removeAttribute_1(\org\allbinary\logic\communication\http\request\session\WeblisketSessionData::$REMOVABLEPASSWORD);
    }
    public function getFormData_0() {
        $this->authenticated = $this->weblisketSession->getAuthentication_0();
        $this->sessionUserName = $this->weblisketSession->getUserName_0();
        $this->role = $this->weblisketSession->getRole_0();
        $this->attemptsInteger = $this->weblisketSession->getAttempts_0();
        $this->timeout = $this->weblisketSession->getTimeout_0();
    }
    public function nextAttempt_0() {
        if ((($this->attemptsInteger !== null) && (\JN::intValue_0($this->attemptsInteger) > 0))) {
            $this->weblisketSession->setAttempts_1(\JR::box('Integer', \JR::i32(\JN::intValue_0($this->attemptsInteger) + 1)));
        } else {
            $this->weblisketSession->setAttempts_1(\JR::box('Integer', 1));
        }
    }
    public function changePassword_0() {
        try {
            $userName = $this->request->getParameter_1(\org\allbinary\logic\communication\http\request\session\WeblisketSessionData::$REMOVABLEUSERNAME);
            $password = $this->request->getParameter_1(\org\allbinary\logic\communication\http\request\session\WeblisketSessionData::$REMOVABLEPASSWORD);
            $newPassword = $this->request->getParameter_1(\org\allbinary\logic\communication\http\request\session\WeblisketSessionData::$REMOVABLENEWPASSWORD);
            $newReenteredPassword = $this->request->getParameter_1(\org\allbinary\logic\communication\http\request\session\WeblisketSessionData::$REMOVABLEREENTERNEWPASSWORD);
            if ((\JS::compareTo_1($newPassword, $newReenteredPassword) != 0)) {
                return false;
            }
            $installerInfo = (new \org\allbinary\business\init\InstallerInfo())->jinit_InstallerInfo_0();
            if ($installerInfo->isValid_2($userName, $password)) {
                $installerInfo->setPassword_1($newPassword);
                $installerInfo->write_0();
                $this->weblisketSession->setUserName_1($userName);
                $this->weblisketSession->setPassword_1($newPassword);
                return true;
            }
            return false;
        } catch (\Throwable $jxN72349) {
            $jcN72349 = \JR::caught($jxN72349);
            if (($jcN72349 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN72349;
            throw \JR::t($e);
            } else if (($jcN72349 instanceof \java\lang\Exception)) {
                $e = $jcN72349;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->JSPTAGERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'invalidateSession()', $e);
            }
            return false;
            } else {
                throw $jxN72349;
            }
        }
    }
    public function invalidateSession_0() {
        try {
            $this->weblisketSession->clear_0();
            return \JN::intValue_0(\JR::box('Integer', \javax\servlet\jsp\tagext\TagSupport::$EVAL_BODY_INCLUDE));
        } catch (\Throwable $jxN73142) {
            $jcN73142 = \JR::caught($jxN73142);
            if (($jcN73142 instanceof \java\lang\Exception)) {
                $e = $jcN73142;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->JSPTAGERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'invalidateSession()', $e);
            }
            return \javax\servlet\jsp\tagext\TagSupport::$SKIP_BODY;
            } else {
                throw $jxN73142;
            }
        }
    }
    public function isSessionOld_0() {
        try {
            if (($this->role !== null)) {
                $timeCreated = $this->weblisketSession->getCreationTime_0();
                $sessionTimout = $this->role->getSessionTimeout_0();
                $calendar = \java\util\Calendar::getInstance_0();
                $timeFirst = \JR::lsub($calendar->getTimeInMillis_0(), $sessionTimout);
                if (($timeFirst > $timeCreated)) {
                    if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->AUTHENTICATION)) {
                        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
                        $stringBuffer->append_1('Session Is Old - Timeout: ');
                        $stringBuffer->appendlong_1($sessionTimout);
                        $stringBuffer->append_1(' Eval: ');
                        $stringBuffer->appendlong_1($timeFirst);
                        $stringBuffer->append_1(' > ');
                        $stringBuffer->appendlong_1($timeCreated);
                        $this->logUtil->putF_3($stringBuffer->toString_0(), $this, 'isSessionOld()');
                    }
                    return \JV::booleanValue_0(true);
                }
            } else {
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->AUTHENTICATION)) {
                    $this->logUtil->putF_3('Role Is Not In Session', $this, 'isSessionOld()');
                }
            }
            return \JN::booleanValue_0($this->isRarelyUsedSession_0());
        } catch (\Throwable $jxN73419) {
            $jcN73419 = \JR::caught($jxN73419);
            if (($jcN73419 instanceof \java\lang\Exception)) {
                $e = $jcN73419;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->JSPTAGERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'isSessionOld()', $e);
            }
            return false;
            } else {
                throw $jxN73419;
            }
        }
    }
    public function isRarelyUsedSession_0() {
        if (($this->role !== null)) {
            $timeCreated = $this->weblisketSession->getCreationTime_0();
            $lastAccess = $this->weblisketSession->getLastAccessedTime_0();
            $timePassed = $this->role->getSessionInactivityTimeout_0();
            $calendar = \java\util\Calendar::getInstance_0();
            $timeFirst = \JR::lsub($calendar->getTimeInMillis_0(), $lastAccess);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->AUTHENTICATION)) {
                $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
                $stringBuffer->append_1('Session Is Rarely Used - Timeout: ');
                $stringBuffer->appendlong_1($lastAccess);
                $stringBuffer->append_1(' Eval: ');
                $stringBuffer->appendlong_1($timeFirst);
                $stringBuffer->append_1(' > ');
                $stringBuffer->appendlong_1($timePassed);
                $this->logUtil->putF_3($stringBuffer->toString_0(), $this, 'isRarelyUsedSession()');
            }
        } else {
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->AUTHENTICATION)) {
                $this->logUtil->putF_3('Role Is Not In Session', $this, 'isRarelyUsedSession()');
            }
        }
        return false;
    }
    public function isRoleValid_0() {
        try {
            $this->makeSessionValid_2(\org\allbinary\business\user\role\BasicUserRoleFactory::getInstance_0()->INSTALLER, $this->userName);
            return \JV::booleanValue_0(true);
        } catch (\Throwable $jxN75087) {
            $jcN75087 = \JR::caught($jxN75087);
            if (($jcN75087 instanceof \java\lang\Exception)) {
                $e = $jcN75087;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->JSPTAGERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'isRoleValid()', $e);
            }
            return false;
            } else {
                throw $jxN75087;
            }
        }
    }
    public function validRole_0() {
        try {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $stringBuffer->append_1('Trying New login<p>');
            return $stringBuffer->toString_0();
        } catch (\Throwable $jxN75375) {
            $jcN75375 = \JR::caught($jxN75375);
            if (($jcN75375 instanceof \java\lang\Exception)) {
                $e = $jcN75375;
            $error = 'Failed to set valid role';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->JSPTAGERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'validRole()', $e);
            }
            return $error;
            } else {
                throw $jxN75375;
            }
        }
    }
    public function invalidRole_0() {
        try {
            $this->weblisketSession->setAuthenticated_1(false);
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $stringBuffer->append_1('Sorry your username and password is invalid on this page.');
            $stringBuffer->append_1('Trying New login<p>');
            return $stringBuffer->toString_0();
        } catch (\Throwable $jxN75714) {
            $jcN75714 = \JR::caught($jxN75714);
            if (($jcN75714 instanceof \java\lang\Exception)) {
                $e = $jcN75714;
            $error = 'Failed to set role invalid';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->JSPTAGERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'invalidRole()', $e);
            }
            return $error;
            } else {
                throw $jxN75714;
            }
        }
    }
    public function isAuthenticationSessionValid_0() {
        try {
            if (\org\allbinary\logic\java\bool\BooleanUtil::getInstance_0()->getFromString_1($this->authenticated)) {
                $size = $this->roles->size_0();
                $index = 0;
                for (; ($index < $size); $index = \JR::i32($index + 1)) {
                    $mustBeOfRole = $this->roles->get_1($index);
                    if ((($this->sessionUserName !== null) && $this->role->equals_1($mustBeOfRole))) {
                        return \JV::booleanValue_0(true);
                    }
                }
                return \JV::booleanValue_0(false);
            }
            return \JV::booleanValue_0(false);
        } catch (\Throwable $jxN76106) {
            $jcN76106 = \JR::caught($jxN76106);
            if (($jcN76106 instanceof \java\lang\Exception)) {
                $e = $jcN76106;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->JSPTAGERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'isAuthenticationSessionValid()', $e);
            }
            return false;
            } else {
                throw $jxN76106;
            }
        }
    }
    public function processIfNewLogin_0() {
        try {
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERERROR)) {
                $this->logUtil->putF_3(((('Starting for User: ' . \JR::s($this->userName)) . ' Attempt: ') . \JR::str($this->weblisketSession->getAttempts_0())), $this, 'processIfNewLogin()');
            }
            if ((((($this->userName !== null) && (\JS::compareTo_1($this->userName, \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING) != 0)) && ($this->password !== null)) && (\JS::compareTo_1($this->password, \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING) != 0))) {
                $login = null;
                $installerInfo = (new \org\allbinary\business\init\InstallerInfo())->jinit_InstallerInfo_0();
                if ($installerInfo->isValid_2($this->userName, $this->password)) {
                    $login = \org\allbinary\globals\GLOBALS2::$LOGINSUCCESS;
                } else {
                    $login = \org\allbinary\globals\GLOBALS2::$LOGINFAILED;
                }
                if ((\JS::compareTo_1($login, \org\allbinary\globals\GLOBALS2::$LOGINSUCCESS) == 0)) {
                    $this->weblisketSession->setAttempts_1(\JR::box('Integer', 0));
                    return \JV::booleanValue_0(true);
                }
                $this->nextAttempt_0();
                return \JV::booleanValue_0(false);
            }
            $this->nextAttempt_0();
            return \JV::booleanValue_0(false);
        } catch (\Throwable $jxN76714) {
            $jcN76714 = \JR::caught($jxN76714);
            if (($jcN76714 instanceof \java\lang\Exception)) {
                $e = $jcN76714;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->JSPTAGERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'processIfNewLogin()', $e);
            }
            return false;
            } else {
                throw $jxN76714;
            }
        }
    }
    public function processInvalidation_0() {
        try {
            if (\org\allbinary\logic\java\bool\BooleanUtil::getInstance_0()->getFromString_1($this->timeout)) {
                $this->invalidateSession_0();
                return \JV::booleanValue_0(true);
            }
            {
                $this->weblisketSession->setTimeout_1(\org\allbinary\logic\java\bool\BooleanFactory::getInstance_0()->TRUE_STRING);
                return \JV::booleanValue_0(false);
            }
        } catch (\Throwable $jxN77659) {
            $jcN77659 = \JR::caught($jxN77659);
            if (($jcN77659 instanceof \java\lang\Exception)) {
                $e = $jcN77659;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->JSPTAGERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'isSetToInvalidate()', $e);
            }
            return false;
            } else {
                throw $jxN77659;
            }
        }
    }
    public function doStartTag_0() {
        try {
            $stringUtil = \org\allbinary\logic\string\StringUtil::getInstance_0();
            $this->request = $this->pageContext->getRequest_0();
            $this->weblisketSession = (new \org\allbinary\logic\communication\http\request\session\BasicWeblisketSession())->jinit_BasicWeblisketSession_1($this->pageContext);
            $this->getFormData_0();
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->JSPTAG)) {
                $this->logUtil->putF_3('Started', $this, $this->tagStrings->DO_START_TAG);
            }
            if (($this->command !== null)) {
                if ((\JS::compareTo_1($this->command, \org\allbinary\globals\GLOBALS2::$CHANGEPASSWORD) == 0)) {
                    if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->JSPTAG)) {
                        $this->logUtil->putF_3('Change Password', $this, $this->tagStrings->DO_START_TAG);
                    }
                    if ((!$this->changePassword_0())) {
                        $this->pageContext->getOut_0()->print_1('Password Change Attempt Failed.<p>');
                        return static::$EVAL_BODY_INCLUDE;
                    } else {
                        $this->pageContext->getOut_0()->print_1('Password Changed Successfully.<p>');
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
                        if ((((($this->userName !== null) && (\JS::compareTo_1($this->userName, \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING) != 0)) && ($this->password !== null)) && (\JS::compareTo_1($this->password, \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING) != 0))) {
                            $this->pageContext->getOut_0()->print_1('Sorry your username and/or password is invalid.<p>');
                        }
                    }
                    if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->JSPTAG)) {
                        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
                        $stringBuffer->append_1('Major authentication error - userName: ');
                        $stringBuffer->append_1($this->userName);
                        $stringBuffer->append_1(' Password: ');
                        $stringBuffer->append_1($this->password);
                        $stringBuffer->append_1(' Command: ');
                        $stringBuffer->append_1($this->command);
                        $this->logUtil->putF_3($stringBuffer->toString_0(), $this, $this->tagStrings->DO_START_TAG);
                    }
                    if ((\JS::compareTo_1($this->command, \org\allbinary\globals\GLOBALS2::$PROCESSBODYIFAUTHENTICATED) == 0)) {
                        return \javax\servlet\jsp\tagext\TagSupport::$SKIP_BODY;
                    } else {
                        return \javax\servlet\jsp\tagext\TagSupport::$EVAL_BODY_INCLUDE;
                    }
                }
            }
            return static::$SKIP_BODY;
        } catch (\Throwable $jxN78050) {
            $jcN78050 = \JR::caught($jxN78050);
            if (($jcN78050 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN78050;
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendJspTagLicensingRedirect_2($this->pageContext, $e);
            return static::$SKIP_BODY;
            } else if (($jcN78050 instanceof \java\lang\Exception)) {
                $e = $jcN78050;
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendJspTagRedirect_2($this->pageContext, $e);
            return static::$SKIP_BODY;
            } else {
                throw $jxN78050;
            }
        }
    }
}

\admin\tags\FileAuthenticationTag::jclinit();

