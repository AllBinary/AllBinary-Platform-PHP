<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\system\security\licensing;

class AbeClientInformationData extends \java\lang\Object_ {
    public $KEY = null;
    public $NAME = null;
    public $VERSION = null;
    public $SPECIALNAME = null;
    public $LICENSEID = null;
    public $LICENSE_TYPE = null;
    public $PREVIOUSLICENSEID = null;
    public $OSNAME = null;
    public $OSARCH = null;
    public $OSVERSION = null;
    public $OS = null;
    public $HARDWARE = null;
    public $LICENSESERVERS = null;
    public $NEWLICENSE = null;
    public $ISNEW = null;
    public $SPECIAL = null;
    public static $jci_AbeClientInformationData = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_AbeClientInformationData) {
            return;
        }
        self::$jci_AbeClientInformationData = true;
        self::$instance = (new \org\allbinary\logic\system\security\licensing\AbeClientInformationData())->jinit_AbeClientInformationData_0();
    }

    public function initFields_AbeClientInformationData() {
        $this->KEY = 'KEY';
        $this->NAME = 'NAME';
        $this->VERSION = 'VERSION';
        $this->SPECIALNAME = 'SPECIALNAME';
        $this->LICENSEID = 'LICENSEID';
        $this->LICENSE_TYPE = 'LICENSETYPE';
        $this->PREVIOUSLICENSEID = 'PREVIOUSLICENSEID';
        $this->OSNAME = 'OSNAME';
        $this->OSARCH = 'OSARCH';
        $this->OSVERSION = 'OSVERSION';
        $this->OS = 'OS';
        $this->HARDWARE = 'HARDWARE';
        $this->LICENSESERVERS = 'LICENSESERVERS';
        $this->NEWLICENSE = 'NEWLICENSE';
        $this->ISNEW = 'ISNEW';
        $this->SPECIAL = 'SPECIAL';
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_AbeClientInformationData_0() {
        $this->jinit_Object_0();
        $this->initFields_AbeClientInformationData();
        return $this;
    }
}

\org\allbinary\logic\system\security\licensing\AbeClientInformationData::jclinit();

