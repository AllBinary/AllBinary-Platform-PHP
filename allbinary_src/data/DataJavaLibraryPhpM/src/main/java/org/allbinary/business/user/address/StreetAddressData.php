<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\address;

class StreetAddressData extends \java\lang\Object_ {
    public static $jci_StreetAddressData = false;
    public static $MAX = 255;
    public static $MIN = 0;
    public static $FORM = 'FORM';
    public static $STATES = 'STATES';
    public static $NUMBEROFADDRESSES = 'STREETADDRESS_NUMBEROFADDRESSES';
    public static $ID = 'STREETADDRESS_ID';
    public static $DEFAULT = 'STREETADDRESS_DEFAULT_ADDRESS';
    public static $ADDRESS = 'STREETADDRESS_ADDRESS';
    public static $NAME = 'STREETADDRESS_NAME';
    public static $STREET = 'STREETADDRESS_STREET';
    public static $CITY = 'STREETADDRESS_CITY';
    public static $STATE = 'STREETADDRESS_STATE';
    public static $CODE = 'STREETADDRESS_CODE';
    public static $COUNTRY = 'STREETADDRESS_COUNTRY';

    public static function jclinit() {
        if (self::$jci_StreetAddressData) {
            return;
        }
        self::$jci_StreetAddressData = true;
    }

    public function initFields_StreetAddressData() {
        return $this;
    }
    public function jinit_StreetAddressData_0() {
        $this->jinit_Object_0();
        $this->initFields_StreetAddressData();
        return $this;
    }
}

\org\allbinary\business\user\address\StreetAddressData::jclinit();

