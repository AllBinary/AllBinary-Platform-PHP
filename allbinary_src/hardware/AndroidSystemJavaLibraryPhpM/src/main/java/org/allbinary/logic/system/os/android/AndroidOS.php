<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\system\os\android;

class AndroidOS extends \org\allbinary\logic\system\os\GenericOperatingSystem {
    public $stringBuffer = null;
    public $DEVICE_ID = null;
    public $DEVICE_SOFTWARE_VERSION = null;
    public $LINE_1_NUMBER = null;
    public $OUYA = null;
    public static $jci_AndroidOS = false;

    public static function jclinit() {
        if (self::$jci_AndroidOS) {
            return;
        }
        self::$jci_AndroidOS = true;
    }

    public function initFields_AndroidOS() {
        $this->stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $this->DEVICE_ID = 'DeviceId';
        $this->DEVICE_SOFTWARE_VERSION = 'DeviceSoftwareVersion';
        $this->LINE_1_NUMBER = 'Line1Number';
        $this->OUYA = 'ouya';
        return $this;
    }
    public function jinit_AndroidOS_0() {
        $this->jinit_GenericOperatingSystem_0();
        $this->initFields_AndroidOS();
        $SDK_VERSION = \org\allbinary\android\AndroidInfoFactory::getInstance_0()->getVersion_0();
        if (($SDK_VERSION > 10)) {
            $this->scalable = true;
        }
        $properties = \org\allbinary\logic\system\os\android\AndroidSystemProperties::getInstance_0();
        $commonStrings = \org\allbinary\string\CommonSeps::getInstance_0();
        $this->stringBuffer->append_1($this->DEVICE_ID);
        $this->stringBuffer->append_1($commonStrings->EQUALS);
        $this->stringBuffer->append_1($properties->getDeviceId_0());
        $this->stringBuffer->append_1($commonStrings->SPACE);
        $this->stringBuffer->append_1($this->DEVICE_SOFTWARE_VERSION);
        $this->stringBuffer->append_1($commonStrings->EQUALS);
        $this->stringBuffer->append_1($properties->getDeviceSoftwareVersion_0());
        $this->stringBuffer->append_1($commonStrings->SPACE);
        $this->stringBuffer->append_1($this->LINE_1_NUMBER);
        $this->stringBuffer->append_1($commonStrings->EQUALS);
        $this->stringBuffer->append_1($properties->getLine1Number_0());
        $this->stringBuffer->append_1($commonStrings->SPACE);
        $this->stringBuffer->append_1('NetworkCountryIso');
        $this->stringBuffer->append_1($commonStrings->EQUALS);
        $this->stringBuffer->append_1($properties->getNetworkCountryIso_0());
        $this->stringBuffer->append_1($commonStrings->SPACE);
        $this->stringBuffer->append_1('NetworkOperator');
        $this->stringBuffer->append_1($commonStrings->EQUALS);
        $this->stringBuffer->append_1($properties->getNetworkOperator_0());
        $this->stringBuffer->append_1($commonStrings->SPACE);
        $this->stringBuffer->append_1('NetworkOperatorName');
        $this->stringBuffer->append_1($commonStrings->EQUALS);
        $this->stringBuffer->append_1($properties->getNetworkOperatorName_0());
        $this->stringBuffer->append_1($commonStrings->SPACE);
        $this->stringBuffer->append_1('NetworkType');
        $this->stringBuffer->append_1($commonStrings->EQUALS);
        $this->stringBuffer->appendint_1($properties->getNetworkType_0());
        $this->stringBuffer->append_1($commonStrings->SPACE);
        $this->stringBuffer->append_1('PhoneType');
        $this->stringBuffer->append_1($commonStrings->EQUALS);
        $this->stringBuffer->appendint_1($properties->getPhoneType_0());
        $this->stringBuffer->append_1($commonStrings->SPACE);
        $this->stringBuffer->append_1('SimCountryIso');
        $this->stringBuffer->append_1($commonStrings->EQUALS);
        $this->stringBuffer->append_1($properties->getSimCountryIso_0());
        $this->stringBuffer->append_1($commonStrings->SPACE);
        $this->stringBuffer->append_1('SimOperator');
        $this->stringBuffer->append_1($commonStrings->EQUALS);
        $this->stringBuffer->append_1($properties->getSimOperator_0());
        $this->stringBuffer->append_1($commonStrings->SPACE);
        $this->stringBuffer->append_1('SimOperatorName');
        $this->stringBuffer->append_1($commonStrings->EQUALS);
        $this->stringBuffer->append_1($properties->getSimOperatorName_0());
        $this->stringBuffer->append_1($commonStrings->SPACE);
        $this->stringBuffer->append_1('SimSerialNumber');
        $this->stringBuffer->append_1($commonStrings->EQUALS);
        $this->stringBuffer->append_1($properties->getSimSerialNumber_0());
        $this->stringBuffer->append_1($commonStrings->SPACE);
        $this->stringBuffer->append_1('SubscriberId');
        $this->stringBuffer->append_1($commonStrings->EQUALS);
        $this->stringBuffer->append_1($properties->getSubscriberId_0());
        $this->stringBuffer->append_1($commonStrings->SPACE);
        $this->stringBuffer->append_1('VoiceMailAlphaTag');
        $this->stringBuffer->append_1($commonStrings->EQUALS);
        $this->stringBuffer->append_1($properties->getVoiceMailAlphaTag_0());
        $this->stringBuffer->append_1($commonStrings->SPACE);
        $this->stringBuffer->append_1('VoiceMailNumber');
        $this->stringBuffer->append_1($commonStrings->EQUALS);
        $this->stringBuffer->append_1($properties->getVoiceMailNumber_0());
        $this->stringBuffer->append_1($commonStrings->SPACE);
        return $this;
    }
    public function isOverScan_0() {
        $properties = \org\allbinary\logic\system\os\android\AndroidSystemProperties::getInstance_0();
        if ((\JS::indexOf_1(\JS::toLowerCase_0($properties->getDevice_0()), $this->OUYA) >= 0)) {
            return true;
        }
        return false;
    }
    public function getOverScanXPercent_0() {
        return 90;
    }
    public function getOverScanYPercent_0() {
        return 90;
    }
    public function toString_0() {
        $osBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $osBuffer->append_1(parent::toString_0());
        $osBuffer->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->SPACE);
        $osBuffer->append_1("Other System Info: \n");
        $osBuffer->append_1($this->stringBuffer->toString_0());
        return $osBuffer->toString_0();
    }
}

\org\allbinary\logic\system\os\android\AndroidOS::jclinit();

