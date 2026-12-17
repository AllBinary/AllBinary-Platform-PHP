<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class AuthenticationHelper extends \admin\taghelpers\TagHelper {
    public $logUtil = null;
    public $weblisketSession = null;
    public $authenticated = null;
    public $sessionUserName = null;
    public $role = null;
    public $timeout = null;
    public $attemptsInteger = null;
    public static $jci_AuthenticationHelper = false;

    public static function jclinit() {
        if (self::$jci_AuthenticationHelper) {
            return;
        }
        self::$jci_AuthenticationHelper = true;
    }

    public function initFields_AuthenticationHelper() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_AuthenticationHelper_2_HashMap_PageContext($hashMap, $pageContext) {
        $this->jinit_AuthenticationHelper_2($hashMap, $pageContext->getRequest_0());
        return $this;
    }
    public function jinit_AuthenticationHelper_2_HashMap_HttpServletRequest($hashMap, $httpServletRequest) {
        $this->jinit_TagHelper_0();
        $this->initFields_AuthenticationHelper();
        $this->weblisketSession = (new \org\allbinary\logic\communication\http\request\session\WeblisketSession())->jinit_WeblisketSession_2($hashMap, $httpServletRequest);
        $this->getFormData_0();
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->AUTHENTICATION)) {
            $this->logUtil->putF_3($this->outputSessionInfo_0(), $this, $this->commonStrings->CONSTRUCTOR);
        }
        return $this;
    }
    public function getFormData_0() {
        $this->authenticated = $this->weblisketSession->getAuthentication_0();
        $this->sessionUserName = $this->weblisketSession->getUserName_0();
        $this->role = $this->weblisketSession->getRole_0();
        $this->attemptsInteger = $this->weblisketSession->getAttempts_0();
        $this->timeout = $this->weblisketSession->getTimeout_0();
    }
    public function invalidateSession_0() {
        try {
            $this->weblisketSession->clear_0();
            return \JR::box('Integer', \javax\servlet\jsp\tagext\TagSupport::$EVAL_BODY_INCLUDE);
        } catch (\Throwable $jxN73442) {
            $jcN73442 = \JR::caught($jxN73442);
            if (($jcN73442 instanceof \java\lang\Exception)) {
                $e = $jcN73442;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->AUTHENTICATIONERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'invalidateSession()', $e);
            }
            return null;
            } else {
                throw $jxN73442;
            }
        }
    }
    public function isSessionOld_0() {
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
                return true;
            }
        } else {
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->AUTHENTICATION)) {
                $this->logUtil->putF_3('Role Is Not In Session', $this, 'isSessionOld()');
            }
        }
        return $this->isRarelyUsedSession_0();
    }
    public function isRarelyUsedSession_0() {
        if (($this->role !== null)) {
            $timeCreated = $this->weblisketSession->getCreationTime_0();
            $lastAccess = $this->weblisketSession->getLastAccessedTime_0();
            $inactivityAllowed = $this->role->getSessionInactivityTimeout_0();
            $calendar = \java\util\Calendar::getInstance_0();
            $timeFirst = \JR::lsub($calendar->getTimeInMillis_0(), $lastAccess);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->AUTHENTICATION)) {
                $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
                $stringBuffer->append_1('Session Is Rarely Used - Timeout: ');
                $stringBuffer->appendlong_1($lastAccess);
                $stringBuffer->append_1(' Eval: ');
                $stringBuffer->appendlong_1($timeFirst);
                $stringBuffer->append_1(' > ');
                $stringBuffer->appendlong_1($inactivityAllowed);
                $this->logUtil->putF_3($stringBuffer->toString_0(), $this, 'isRarelyUsedSession()');
            }
        } else {
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->AUTHENTICATION)) {
                $this->logUtil->putF_3('Role Is Not In Session', $this, 'isRarelyUsedSession()');
            }
        }
        return false;
    }
    public function validRole_0() {
        try {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $stringBuffer->append_1('Trying New login<p/>');
            return $stringBuffer->toString_0();
        } catch (\Throwable $jxN75190) {
            $jcN75190 = \JR::caught($jxN75190);
            if (($jcN75190 instanceof \java\lang\Exception)) {
                $e = $jcN75190;
            $error = 'Failed to set valid role';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->AUTHENTICATIONERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'validRole()', $e);
            }
            return $error;
            } else {
                throw $jxN75190;
            }
        }
    }
    public function invalidRole_0() {
        try {
            $this->weblisketSession->setAuthenticated_1(false);
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $stringBuffer->append_1('Sorry your username and password is invalid on this page. ');
            $stringBuffer->append_1('Trying New login<p/>');
            return $stringBuffer->toString_0();
        } catch (\Throwable $jxN75518) {
            $jcN75518 = \JR::caught($jxN75518);
            if (($jcN75518 instanceof \java\lang\Exception)) {
                $e = $jcN75518;
            $error = 'Failed to set role invalid';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->AUTHENTICATIONERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'invalidRole()', $e);
            }
            return $error;
            } else {
                throw $jxN75518;
            }
        }
    }
    public function isAuthenticated_0() {
        if (\org\allbinary\logic\java\bool\BooleanUtil::getInstance_0()->getFromString_1($this->authenticated)) {
            return true;
        } else {
            return false;
        }
    }
    public function isAuthenticationSessionValid_1($roles) {
        try {
            if (($this->role !== null)) {
                if ($this->isAuthenticated_0()) {
                    if (($this->sessionUserName !== null)) {
                        $basicUserRole = $this->role->getBasicUserRole_0();
                        $basicUserRoleArray = $roles->toArray_0();
                        $size = \count($basicUserRoleArray);
                        $index = 0;
                        for (; ($index < $size); $index = \JR::i32($index + 1)) {
                            $mustBeOfRole = $basicUserRoleArray[$index];
                            if ($basicUserRole->equals_1($mustBeOfRole)) {
                                if ($basicUserRole->equals_1(\org\allbinary\business\user\role\UserRoleFactory::getInstance_0()->CUSTOMER)) {
                                    $userEntityInterface = \org\allbinary\data\tables\user\UserEntityFactory::getInstance_0();
                                    $userInterface = $userEntityInterface->getUser_1($this->sessionUserName);
                                    if ((!\JV::booleanValue_0($userInterface->isSessionValid_0()))) {
                                        return false;
                                    }
                                }
                                return true;
                            }
                        }
                    }
                    return false;
                }
            } else {
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->AUTHENTICATION)) {
                    $this->logUtil->putF_3('Role Is Not In Session', $this, 'isAuthenticationSessionValid()');
                }
            }
            return false;
        } catch (\Throwable $jxN76009) {
            $jcN76009 = \JR::caught($jxN76009);
            if (($jcN76009 instanceof \java\lang\Exception)) {
                $e = $jcN76009;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->AUTHENTICATIONERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'isAuthenticatedSessionValid()', $e);
            }
            return false;
            } else {
                throw $jxN76009;
            }
        }
    }
    public function nextAttempt_0() {
        if ((($this->attemptsInteger !== null) && (\JN::intValue_0($this->attemptsInteger) > 0))) {
            $this->weblisketSession->setAttempts_1(\JR::box('Integer', \JR::i32(\JN::intValue_0($this->attemptsInteger) + 1)));
        } else {
            $this->weblisketSession->setAttempts_1(\JR::box('Integer', 1));
        }
    }
    public function processIfNewLogin_2($userName, $password) {
        try {
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->AUTHENTICATIONERROR)) {
                $this->logUtil->putF_3(('Starting: ' . \JR::s($userName)), $this, 'processIfNewLogin()');
            }
            if ((((($userName !== null) && (\JS::compareTo_1($userName, \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING) != 0)) && ($password !== null)) && (\JS::compareTo_1($password, \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING) != 0))) {
                $login = null;
                $userEntityInterface = \org\allbinary\data\tables\user\UserEntityFactory::getInstance_0();
                $login = $userEntityInterface->login_2($userName, $password);
                if ((\JS::compareTo_1($login, \org\allbinary\globals\GLOBALS2::$LOGINSUCCESS) == 0)) {
                    $userInterface = $userEntityInterface->getUser_1($userName);
                    if (\JV::booleanValue_0($userInterface->isSessionValid_0())) {
                        $this->weblisketSession->setAttempts_1(\JR::box('Integer', 0));
                        return true;
                    }
                }
                $this->nextAttempt_0();
                return false;
            }
            $this->nextAttempt_0();
            return false;
        } catch (\Throwable $jxN77238) {
            $jcN77238 = \JR::caught($jxN77238);
            if (($jcN77238 instanceof \java\lang\Exception)) {
                $e = $jcN77238;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->AUTHENTICATIONERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'processIfNewLogin()', $e);
            }
            return false;
            } else {
                throw $jxN77238;
            }
        }
    }
    public function processInvalidation_0() {
        try {
            if (\org\allbinary\logic\java\bool\BooleanUtil::getInstance_0()->getFromString_1($this->timeout)) {
                $this->invalidateSession_0();
                return true;
            }
            {
                $this->weblisketSession->setTimeout_1(\org\allbinary\logic\java\bool\BooleanFactory::getInstance_0()->TRUE_STRING);
                return false;
            }
        } catch (\Throwable $jxN78173) {
            $jcN78173 = \JR::caught($jxN78173);
            if (($jcN78173 instanceof \java\lang\Exception)) {
                $e = $jcN78173;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->AUTHENTICATIONERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'processInvalidation()', $e);
            }
            return false;
            } else {
                throw $jxN78173;
            }
        }
    }
    public function outputSessionInfo_0() {
        try {
            $calendar = \java\util\Calendar::getInstance_0();
            $timeCreated = $this->weblisketSession->getCreationTime_0();
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $lastAccess = $this->weblisketSession->getLastAccessedTime_0();
            $stringBuffer->append_1((('Time Since Last Access: ' . ((\JR::lsub($calendar->getTimeInMillis_0(), $lastAccess)))) . "<br/>\n"));
            if (($this->role !== null)) {
                $stringBuffer->append_1('Auth: ');
                $stringBuffer->append_1($this->authenticated);
                $stringBuffer->append_1(' UserName: ');
                $stringBuffer->append_1($this->sessionUserName);
                $stringBuffer->append_1(' Role: ');
                $stringBuffer->append_1($this->role->toString_0());
                $stringBuffer->append_1("<br/>\n");
                $stringBuffer->append_1('Time Left: ');
                $stringBuffer->appendlong_1((\JR::lsub($this->role->getSessionTimeout_0(), (\JR::lsub($calendar->getTimeInMillis_0(), $timeCreated)))));
                $stringBuffer->append_1("<br/>\n");
                $stringBuffer->append_1('Inactivity Time Allowed: ');
                $stringBuffer->appendlong_1($this->role->getSessionTimeout_0());
                $stringBuffer->append_1("<br/>\n");
                $stringBuffer->append_1('Inactivity Time Allowed: ');
                $stringBuffer->appendlong_1($this->role->getSessionInactivityTimeout_0());
                $stringBuffer->append_1("<br/>\n");
            } else {
                $stringBuffer->append_1("Role Is Not Set<br/>\n");
            }
            return $stringBuffer->toString_0();
        } catch (\Throwable $jxN78549) {
            $jcN78549 = \JR::caught($jxN78549);
            if (($jcN78549 instanceof \java\lang\Exception)) {
                $e = $jcN78549;
            return 'Error';
            } else {
                throw $jxN78549;
            }
        }
    }
    public function getRole_0() {
        return $this->role;
    }
    public function jinit_AuthenticationHelper_2($a1, $a2) {
        if (\JR::isA($a1, 'HashMap') && \JR::isA($a2, 'PageContext')) {
            return $this->jinit_AuthenticationHelper_2_HashMap_PageContext($a1, $a2);
        }
        if (\JR::isA($a1, 'HashMap') && \JR::isA($a2, 'HttpServletRequest')) {
            return $this->jinit_AuthenticationHelper_2_HashMap_HttpServletRequest($a1, $a2);
        }
        return $this->jinit_AuthenticationHelper_2_HashMap_PageContext($a1, $a2);
    }
}

\admin\taghelpers\AuthenticationHelper::jclinit();

