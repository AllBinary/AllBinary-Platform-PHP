<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\system\os\android;

class AndroidSystemProperties extends \java\lang\Object_ {
    public $commonStrings = null;
    public static $jci_AndroidSystemProperties = false;
    public static $SINGLETON = null;

    public static function jclinit() {
        if (self::$jci_AndroidSystemProperties) {
            return;
        }
        self::$jci_AndroidSystemProperties = true;
        self::$SINGLETON = (new \org\allbinary\logic\system\os\android\AndroidSystemProperties())->jinit_AndroidSystemProperties_1(\org\allbinary\data\resource\ResourceUtil::getInstance_0()->getContext_0());
    }

    public function initFields_AndroidSystemProperties() {
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$SINGLETON;
    }
    public function jinit_AndroidSystemProperties_1($context) {
        $this->jinit_Object_0();
        $this->initFields_AndroidSystemProperties();
        return $this;
    }
    public function getDeviceId_0() {
        return \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
    }
    public function getDeviceSoftwareVersion_0() {
        return $this->commonStrings->DISABLE;
    }
    public function getLine1Number_0() {
        return $this->commonStrings->DISABLE;
    }
    public function getNetworkCountryIso_0() {
        return $this->commonStrings->DISABLE;
    }
    public function getNetworkOperator_0() {
        return $this->commonStrings->DISABLE;
    }
    public function getNetworkOperatorName_0() {
        return $this->commonStrings->DISABLE;
    }
    public function getSimCountryIso_0() {
        return $this->commonStrings->DISABLE;
    }
    public function getSimOperator_0() {
        return $this->commonStrings->DISABLE;
    }
    public function getSimOperatorName_0() {
        return $this->commonStrings->DISABLE;
    }
    public function getSimSerialNumber_0() {
        return $this->commonStrings->DISABLE;
    }
    public function getSubscriberId_0() {
        return $this->commonStrings->DISABLE;
    }
    public function getVoiceMailAlphaTag_0() {
        return $this->commonStrings->DISABLE;
    }
    public function getVoiceMailNumber_0() {
        return $this->commonStrings->DISABLE;
    }
    public function getNetworkType_0() {
        return -1;
    }
    public function getPhoneType_0() {
        return -1;
    }
    public function getBoard_0() {
        return \android\os\Build::$BOARD;
    }
    public function getBrand_0() {
        return \android\os\Build::$BRAND;
    }
    public function getDevice_0() {
        return \android\os\Build::$DEVICE;
    }
    public function getFingerprint_0() {
        return \android\os\Build::$FINGERPRINT;
    }
    public function getHost_0() {
        return \android\os\Build::$HOST;
    }
    public function getId_0() {
        return \android\os\Build::$ID;
    }
    public function getModel_0() {
        return \android\os\Build::$MODEL;
    }
    public function getProduct_0() {
        return \android\os\Build::$PRODUCT;
    }
    public function getTags_0() {
        return \android\os\Build::$TAGS;
    }
    public function getTime_0() {
        return \android\os\Build::$TIME;
    }
    public function getType_0() {
        return \android\os\Build::$TYPE;
    }
    public function getUser_0() {
        return \android\os\Build::$USER;
    }
}

\org\allbinary\logic\system\os\android\AndroidSystemProperties::jclinit();

