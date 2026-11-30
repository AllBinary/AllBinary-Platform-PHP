<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\init;

class LicenseInitInfo extends \java\lang\Object_ {
    public $id = null;
    public $serverVector = null;
    public static $jci_LicenseInitInfo = false;

    public static function jclinit() {
        if (self::$jci_LicenseInitInfo) {
            return;
        }
        self::$jci_LicenseInitInfo = true;
    }

    public function initFields_LicenseInitInfo() {
        $this->id = \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
        $this->serverVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $this;
    }
    public function jinit_LicenseInitInfo_0() {
        $this->jinit_Object_0();
        $this->initFields_LicenseInitInfo();
        return $this;
    }
    public function getLicenseId_0() {
        return $this->id;
    }
    public function getServer_1($index) {
        return $this->serverVector->objectArray[$index];
    }
    public function getNumberOfServers_0() {
        return $this->serverVector->size_0();
    }
    public function setLicenseId_1($value) {
        $this->id = $value;
    }
    public function clearServers_0() {
        $this->serverVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
    }
    public function setServer_2($value, $index) {
        $this->serverVector->addAt_2($index, $value);
    }
    public function addServer_1($value) {
        $this->serverVector->add_1($value);
    }
    public function getServerList_0() {
        return $this->serverVector;
    }
    public function setServerList_1($servers) {
        if ((\JR::same(\org\allbinary\debug\DebugFactory::getInstance_0(), \org\allbinary\debug\NoDebug::getInstance_0()))) {
            $this->serverVector = $servers;
        }
    }
}

\org\allbinary\business\init\LicenseInitInfo::jclinit();

