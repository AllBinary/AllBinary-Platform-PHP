<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\http\request\session;

class BasicWeblisketSession extends \java\lang\Object_ {
    public $session = null;
    public $pageContext = null;
    public static $jci_BasicWeblisketSession = false;

    public static function jclinit() {
        if (self::$jci_BasicWeblisketSession) {
            return;
        }
        self::$jci_BasicWeblisketSession = true;
    }

    public function initFields_BasicWeblisketSession() {
        return $this;
    }
    public function jinit_BasicWeblisketSession_1($pageContext) {
        $this->jinit_Object_0();
        $this->initFields_BasicWeblisketSession();
        $this->pageContext = $pageContext;
        $request = $pageContext->getRequest_0();
        $this->session = $request->getSession_1(true);
        return $this;
    }
    public function setRole_1($aRole) {
        $this->session->setAttribute_2(\JV::toString_0(\org\allbinary\business\user\role\BasicUserRoleData::$NAME), $aRole);
    }
    public function getRole_0() {
        return $this->session->getAttribute_1(\JV::toString_0(\org\allbinary\business\user\role\BasicUserRoleData::$NAME));
    }
    public function setPassword_1($password) {
        $this->session->setAttribute_2(\org\allbinary\business\user\UserData::$PASSWORD, $password);
    }
    public function setUserName_1($userName) {
        $this->session->setAttribute_2(\org\allbinary\business\user\UserData::$USERNAME, $userName);
    }
    public function setPaymentMethod_1($value) {
        $this->session->setAttribute_2(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$NAME), $value);
    }
    public function setAuthenticated_0() {
        $this->session->setAttribute_2(\org\allbinary\logic\communication\http\request\session\WeblisketSessionData::$AUTHENTICATED, \org\allbinary\logic\java\bool\BooleanFactory::getInstance_0()->TRUE_STRING);
    }
    public function setAttempts_1($value) {
        $this->session->setAttribute_2(\org\allbinary\logic\communication\http\request\session\WeblisketSessionData::$ATTEMPTS, $value);
    }
    public function setTimeout_1($value) {
        $this->session->setAttribute_2(\org\allbinary\logic\communication\http\request\session\WeblisketSessionData::$TIMEOUT, $value);
    }
    public function setStoreName_1($value) {
        $this->session->setAttribute_2(\org\allbinary\business\context\modules\storefront\StoreFrontData::getInstance_0()->NAME, $value);
    }
    public function getWebAppPath_0() {
        return $this->session->getAttribute_1(\org\allbinary\globals\GLOBALS2::$WEBAPPPATH);
    }
    public function getUserName_0() {
        return $this->session->getAttribute_1(\org\allbinary\business\user\UserData::$USERNAME);
    }
    public function getPassword_0() {
        return $this->session->getAttribute_1(\org\allbinary\business\user\UserData::$PASSWORD);
    }
    public function getPaymentMethod_0() {
        return $this->session->getAttribute_1(\JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$NAME));
    }
    public function getAuthentication_0() {
        return $this->session->getAttribute_1(\org\allbinary\logic\communication\http\request\session\WeblisketSessionData::$AUTHENTICATED);
    }
    public function getAttempts_0() {
        return $this->session->getAttribute_1(\org\allbinary\logic\communication\http\request\session\WeblisketSessionData::$ATTEMPTS);
    }
    public function getTimeout_0() {
        return $this->session->getAttribute_1(\org\allbinary\logic\communication\http\request\session\WeblisketSessionData::$TIMEOUT);
    }
    public function getStoreName_0() {
        return $this->session->getAttribute_1(\org\allbinary\business\context\modules\storefront\StoreFrontData::getInstance_0()->NAME);
    }
    public function setAuthenticated_1($value) {
        $this->session->setAttribute_2(\org\allbinary\logic\communication\http\request\session\WeblisketSessionData::$AUTHENTICATED, \org\allbinary\logic\java\bool\BooleanFactory::getInstance_0()->FALSE_STRING);
    }
    public function clear_0() {
        $this->session->removeAttribute_1(\org\allbinary\logic\communication\http\request\session\WeblisketSessionData::$AUTHENTICATED);
        $this->session->removeAttribute_1(\org\allbinary\logic\communication\http\request\session\WeblisketSessionData::$TIMEOUT);
        $this->session->removeAttribute_1(\JV::toString_0(\org\allbinary\business\user\role\BasicUserRoleData::$NAME));
        $this->session->removeAttribute_1(\org\allbinary\business\user\UserData::$USERNAME);
    }
    public function getCreationTime_0() {
        return $this->session->getCreationTime_0();
    }
    public function getLastAccessedTime_0() {
        $lastAccessedTime = $this->session->getLastAccessedTime_0();
        return $lastAccessedTime;
    }
}

\org\allbinary\logic\communication\http\request\session\BasicWeblisketSession::jclinit();

