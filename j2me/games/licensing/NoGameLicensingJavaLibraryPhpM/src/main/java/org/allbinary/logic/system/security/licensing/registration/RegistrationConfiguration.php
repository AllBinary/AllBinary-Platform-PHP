<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\system\security\licensing\registration;

class RegistrationConfiguration extends \java\lang\Object_ {
    public $registrationCode = null;
    public $NAME = null;
    public static $jci_RegistrationConfiguration = false;
    public static $SINGLETON = null;

    public static function jclinit() {
        if (self::$jci_RegistrationConfiguration) {
            return;
        }
        self::$jci_RegistrationConfiguration = true;
        self::$SINGLETON = (new \org\allbinary\logic\system\security\licensing\registration\RegistrationConfiguration())->jinit_RegistrationConfiguration_0();
    }

    public function initFields_RegistrationConfiguration() {
        $this->registrationCode = 'No Registration Code';
        $this->NAME = 'registrationid';
        return $this;
    }
    public function jinit_RegistrationConfiguration_0() {
        $this->jinit_Object_0();
        $this->initFields_RegistrationConfiguration();
        return $this;
    }
    public static function getInstance_0() {
        return self::$SINGLETON;
    }
    public function read_0() {
    }
    public function write_0() {
    }
    public function toString_0() {
        return (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('Registration Code: ')->append_1($this->getRegistrationCode_0())->toString_0();
    }
    public function setRegistrationCode_1($registrationCode) {
        $this->registrationCode = $registrationCode;
    }
    public function getRegistrationCode_0() {
        return $this->registrationCode;
    }
}

\org\allbinary\logic\system\security\licensing\registration\RegistrationConfiguration::jclinit();

