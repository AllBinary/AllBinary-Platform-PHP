<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\init;

class LicenseInitInfo extends \java\lang\Object_ {
    public $id = null;
    public $serverList = null;
    public static $jci_LicenseInitInfo = false;

    public static function jclinit() {
        if (self::$jci_LicenseInitInfo) {
            return;
        }
        self::$jci_LicenseInitInfo = true;
    }

    public function initFields_LicenseInitInfo() {
        $this->id = \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
        $this->serverList = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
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
        return $this->serverList->get_1($index);
    }
    public function getNumberOfServers_0() {
        return $this->serverList->size_0();
    }
    public function setLicenseId_1($value) {
        $this->id = $value;
    }
    public function clearServers_0() {
        $this->serverList->clear_0();
    }
    public function setServer_2($value, $index) {
        $this->serverList->addAt_2($index, $value);
    }
    public function addServer_1($value) {
        $this->serverList->add_1($value);
    }
    public function getServerList_0() {
        return $this->serverList;
    }
    public function setServerList_1($servers) {
        if ((\JR::same(\org\allbinary\debug\DebugFactory::getInstance_0(), \org\allbinary\debug\NoDebug::getInstance_0()))) {
            $this->serverList = $servers;
        }
    }
}

\org\allbinary\business\init\LicenseInitInfo::jclinit();

