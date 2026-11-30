<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class AuthenticationHelperUtil extends \java\lang\Object_ {
    public $logUtil = null;
    public static $jci_AuthenticationHelperUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_AuthenticationHelperUtil) {
            return;
        }
        self::$jci_AuthenticationHelperUtil = true;
        self::$instance = (new \admin\taghelpers\AuthenticationHelperUtil())->jinit_AuthenticationHelperUtil_0();
    }

    public function initFields_AuthenticationHelperUtil() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }

    public function jinit_AuthenticationHelperUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_AuthenticationHelperUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function isAuthorized_2($authenticationHelper, $filePath) {
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
            $this->logUtil->putF_3((\JR::s(\org\allbinary\string\CommonLabels::getInstance_0()->START) . \JR::s($filePath)), $this, 'isAuthorized()');
        }
        $endIndex = \org\allbinary\logic\communication\http\request\HttpRequestUtil::getInstance_0()->getLastSeparatorIndex_1($filePath);
        $fullPath = (new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2((\JR::s(\org\allbinary\globals\URLGLOBALS::getWebappPath_0()) . \JR::s(\JS::substring_2($filePath, 0, $endIndex))), \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
        $downloadFilePermissions = (new \org\allbinary\logic\communication\http\file\upload\HttpFilePermissions())->jinit_HttpFilePermissions_1($fullPath);
        $userRoles = $downloadFilePermissions->getUserRoles_0();
        $userRole = $authenticationHelper->getRole_0();
        $basicUserRole = $userRole->getBasicUserRole_0();
        if ($userRoles->contains_1($basicUserRole)) {
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                $this->logUtil->putF_3('Authorized', $this, 'isAuthorized()');
            }
            return true;
        } else {
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                $this->logUtil->putF_3(('Not Authorized: ' . \JR::s($basicUserRole->toString_0())), $this, 'isAuthorized()');
            }
            return false;
        }
    }
}

\admin\taghelpers\AuthenticationHelperUtil::jclinit();

