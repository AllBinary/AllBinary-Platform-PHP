<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\http\file\upload;

class HttpFilePermissions extends \java\lang\Object_ {
    public $logUtil = null;
    public $commonStrings = null;
    public $file = null;
    public $userRoles = null;
    public static $jci_HttpFilePermissions = false;

    public static function jclinit() {
        if (self::$jci_HttpFilePermissions) {
            return;
        }
        self::$jci_HttpFilePermissions = true;
    }

    public function initFields_HttpFilePermissions() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->userRoles = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $this;
    }
    public function jinit_HttpFilePermissions_1($fullPath) {
        $this->jinit_Object_0();
        $this->initFields_HttpFilePermissions();
        $this->file = \org\allbinary\logic\io\file\AbFile::createAbFileFromAbPath_1((new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2($fullPath->toFileSystemString_0(), \org\allbinary\logic\communication\http\file\upload\FileUploadData::getInstance_0()->FILE));
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
            $this->logUtil->putF_3(('Loading Privileges: ' . \JR::s($fullPath->toFileSystemString_0())), $this, $this->commonStrings->CONSTRUCTOR);
        }
        if ($this->isFile_0()) {
            $this->userRoles->add_1(\org\allbinary\business\user\role\BasicUserRoleFactory::getInstance_0()->ADMINISTRATOR);
        }
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
            $this->logUtil->putF_3(('User Roles: ' . \JR::str($this->userRoles)), $this, $this->commonStrings->CONSTRUCTOR);
        }
        return $this;
    }
    public function isFile_0() {
        return $this->file->isFile_0();
    }
    public function getUserRoles_0() {
        return $this->userRoles;
    }
}

\org\allbinary\logic\communication\http\file\upload\HttpFilePermissions::jclinit();

