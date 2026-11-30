<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\address;

class BillingAddressData extends \java\lang\Object_ {
    public static $jci_BillingAddressData = false;
    public static $MAX = 255;
    public static $MIN = 0;
    public static $MULTIPLE = 'BILLINGADDRESSES';
    public static $STATES = 'BILLINGADDRESS_STATES';
    public static $SETTOSHIPPINGADDRESS = 'Set To Shipping Address';
    public static $SELECT = 'Select Billing Address';
    public static $SETTOSHIPPINGADDRESSNAME = 'SETTOSHIPPINGADDRESS';
    public static $BILLINGADDRESSES = 'BILLINGADDRESSES';
    public static $BILLINGADDRESS = 'BILLINGADDRESS';
    public static $ID = 'BILLINGADDRESS_ID';
    public static $ADDRESS = 'BILLINGADDRESS_ADDRESS';
    public static $NAME = 'BILLINGADDRESS_NAME';
    public static $STREET = 'BILLINGADDRESS_STREET';
    public static $CITY = 'BILLINGADDRESS_CITY';
    public static $STATE = 'BILLINGADDRESS_STATE';
    public static $CODE = 'BILLINGADDRESS_CODE';
    public static $COUNTRY = 'BILLINGADDRESS_COUNTRY';

    public static function jclinit() {
        if (self::$jci_BillingAddressData) {
            return;
        }
        self::$jci_BillingAddressData = true;
    }

    public function initFields_BillingAddressData() {
        return $this;
    }
    public function jinit_BillingAddressData_0() {
        $this->jinit_Object_0();
        $this->initFields_BillingAddressData();
        return $this;
    }
}

\org\allbinary\business\user\address\BillingAddressData::jclinit();

