<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\init;

class LicenseInitInfoUtil extends \java\lang\Object_ {
    public $INITFILENAME = null;
    public $ABOUT = null;
    public $PRIVACY_POLICY = null;
    public $OFFICIAL_ALLBINARY_SERVICES_SERVER = null;
    public static $jci_LicenseInitInfoUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_LicenseInitInfoUtil) {
            return;
        }
        self::$jci_LicenseInitInfoUtil = true;
        self::$instance = (new \org\allbinary\business\init\LicenseInitInfoUtil())->jinit_LicenseInitInfoUtil_0();
    }

    public function initFields_LicenseInitInfoUtil() {
        $this->INITFILENAME = 'licenseinitdata.dat';
        $this->ABOUT = 'about';
        $this->PRIVACY_POLICY = 'privacy_policy';
        $this->OFFICIAL_ALLBINARY_SERVICES_SERVER = 'https://services.allbinary.com/LicServ/serverssl.php';
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function setFilePath_1($filePath) {
    }
    public function jinit_LicenseInitInfoUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_LicenseInitInfoUtil();
        return $this;
    }
    public function write_1($initData) {
    }
    public function read_0() {
        return $this->readAgain_1(0);
    }
    public function readAgain_1($initializeCounter) {
        $licenseInitInfo = (new \org\allbinary\business\init\LicenseInitInfo())->jinit_LicenseInitInfo_0();
        $licenseInitInfo->clearServers_0();
        $licenseInitInfo->addServer_1($this->OFFICIAL_ALLBINARY_SERVICES_SERVER);
        return $licenseInitInfo;
    }
}

\org\allbinary\business\init\LicenseInitInfoUtil::jclinit();

