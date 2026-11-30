<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\system\security\licensing;

class AbeNoLicense extends \java\lang\Object_ implements \org\allbinary\logic\system\security\licensing\AbeLicenseInterface {
    public $serverVector = null;
    public static $jci_AbeNoLicense = false;
    public static $abeNoLicense = null;

    public static function jclinit() {
        if (self::$jci_AbeNoLicense) {
            return;
        }
        self::$jci_AbeNoLicense = true;
        self::$abeNoLicense = (new \org\allbinary\logic\system\security\licensing\AbeNoLicense())->jinit_AbeNoLicense_0();
    }

    public function initFields_AbeNoLicense() {
        $this->serverVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $this;
    }
    public function jinit_AbeNoLicense_0() {
        $this->jinit_Object_0();
        $this->initFields_AbeNoLicense();
        return $this;
    }
    public static function getInstance_0() {
        return self::$abeNoLicense;
    }
    public function hasKey_0() {
        return false;
    }
    public function getKey_1($keyName) {
        return \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
    }
    public function getLicenseId_0() {
        return \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
    }
    public function getSpecial_0() {
        return \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
    }
    public function getServers_0() {
        return $this->serverVector;
    }
    public function isValid_0() {
        return false;
    }
    public function getLicenseType_0() {
        return \org\allbinary\logic\system\security\licensing\LicenseTypeFactory::getInstance_0()->UNKNOWN;
    }
}

\org\allbinary\logic\system\security\licensing\AbeNoLicense::jclinit();

