<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\system\security\licensing;

class AbeLicenseInterfaceFactory extends \java\lang\Object_ {
    public $logUtil = null;
    public $commonStrings = null;
    public $time = 0;
    public $check = false;
    public $checkPeriod = 0;
    public $abeLicenseInterface = null;
    public static $jci_AbeLicenseInterfaceFactory = false;
    public static $SINGLETON = null;

    public static function jclinit() {
        if (self::$jci_AbeLicenseInterfaceFactory) {
            return;
        }
        self::$jci_AbeLicenseInterfaceFactory = true;
        self::$SINGLETON = (new \org\allbinary\logic\system\security\licensing\AbeLicenseInterfaceFactory())->jinit_AbeLicenseInterfaceFactory_0();
    }

    public function initFields_AbeLicenseInterfaceFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->time = 0;
        $this->check = false;
        $this->checkPeriod = 36000000;
        $this->abeLicenseInterface = null;
        return $this;
    }
    public static function getInstance_0() {
        return self::$SINGLETON;
    }
    public function jinit_AbeLicenseInterfaceFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_AbeLicenseInterfaceFactory();
        return $this;
    }
    public function getLicenseInstance_1($abeClientInformation) {
        if ($this->isTimeToGetKey_0()) {
            return $this->get_1($abeClientInformation);
        } else {
            return $this->abeLicenseInterface;
        }
    }
    public function get_1($abeClientInformation) {
        try {
            $this->logUtil->putF_3('Getting Keys', $this, $this->commonStrings->GET);
            $this->abeLicenseInterface = \org\allbinary\logic\system\security\licensing\AbeNoLicense::getInstance_0();
            $licenseClient = (new \org\allbinary\logic\system\security\licensing\client\AbeLicenseClient())->jinit_AbeLicenseClient_0();
            $this->abeLicenseInterface = $licenseClient->get_1($abeClientInformation);
            if (($this->abeLicenseInterface !== null)) {
                $this->logUtil->putF_3(('Default Key: ' . \JR::s($this->abeLicenseInterface->getKey_1(\org\allbinary\logic\system\security\licensing\AbeClientInformationData::getInstance_0()->KEY))), $this, $this->commonStrings->GET);
            }
            return $this->abeLicenseInterface;
        } catch (\Throwable $jxN69322) {
            $jcN69322 = \JR::caught($jxN69322);
            if (($jcN69322 instanceof \java\io\IOException)) {
                $e = $jcN69322;
            $this->logUtil->put_4('Licensing IO Error', $this, $this->commonStrings->GET, $e);
            throw \JR::t((new \org\allbinary\logic\system\security\licensing\LicensingException())->jinit_LicensingException_1('License Server Connection Error'));
            } else if (($jcN69322 instanceof \java\lang\Exception)) {
                $e = $jcN69322;
            $this->logUtil->put_4('Licensing Failure', $this, $this->commonStrings->GET, $e);
            throw \JR::t((new \org\allbinary\logic\system\security\licensing\LicensingException())->jinit_LicensingException_1(('Unknown License Failure: ' . \JR::s(\JR::getClass($this)->getName_0()))));
            } else {
                throw $jxN69322;
            }
        }
    }
    public function isTimeToGetKey_0() {
        $calendar = \java\util\Calendar::getInstance_0();
        $currentTime = $calendar->getTimeInMillis_0();
        if (((((($this->abeLicenseInterface === null) || (\JR::same($this->abeLicenseInterface, \org\allbinary\logic\system\security\licensing\AbeNoLicense::getInstance_0()))) || (!$this->abeLicenseInterface->hasKey_0())) || $this->isCheck_0()) || (\JR::lsub($currentTime, $this->checkPeriod) > $this->time))) {
            $this->abeLicenseInterface = null;
            $this->time = $currentTime;
            return true;
        } else {
            return false;
        }
    }
    public function setCheck_1($check) {
        $this->check = $check;
    }
    public function isCheck_0() {
        return $this->check;
    }
}

\org\allbinary\logic\system\security\licensing\AbeLicenseInterfaceFactory::jclinit();

