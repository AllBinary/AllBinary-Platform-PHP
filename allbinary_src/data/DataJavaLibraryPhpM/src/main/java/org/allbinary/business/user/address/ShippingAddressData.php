<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\address;

class ShippingAddressData extends \java\lang\Object_ {
    public static $jci_ShippingAddressData = false;
    public static $SETTOBILLINGADDRESS = 'Set To Billing Address';
    public static $SELECT = 'Select Shipping Address';
    public static $SELECTNAME = 'SELECTSHIPPINGADDRESS';
    public static $MULTIPLE = 'SHIPPINGADDRESSES';
    public static $SHIPPINGADDRESSES = 'SHIPPINGADDRESSES';
    public static $SHIPPINGADDRESS = 'SHIPPINGADDRESS';
    public static $ID = 'SHIPPINGADDRESS_ID';
    public static $ADDRESS = 'SHIPPINGADDRESS_ADDRESS';
    public static $NAME = 'SHIPPINGADDRESS_NAME';
    public static $STREET = 'SHIPPINGADDRESS_STREET';
    public static $CITY = 'SHIPPINGADDRESS_CITY';
    public static $STATE = 'SHIPPINGADDRESS_STATE';
    public static $CODE = 'SHIPPINGADDRESS_CODE';
    public static $COUNTRY = 'SHIPPINGADDRESS_COUNTRY';
    public static $TAX = 'SHIPPINGADDRESS_TAX';

    public static function jclinit() {
        if (self::$jci_ShippingAddressData) {
            return;
        }
        self::$jci_ShippingAddressData = true;
    }

    public function initFields_ShippingAddressData() {
        return $this;
    }
    public function jinit_ShippingAddressData_0() {
        $this->jinit_Object_0();
        $this->initFields_ShippingAddressData();
        return $this;
    }
}

\org\allbinary\business\user\address\ShippingAddressData::jclinit();

