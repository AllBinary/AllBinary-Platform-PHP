<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\commerce\money\payment;

class PaymentData extends \java\lang\Object_ {
    public static $jci_PaymentData = false;
    public static $MIN = 4;
    public static $MAX = 19;
    public static $ADDNEW = 'Add New Payment';
    public static $VIEW = 'View Payment';
    public static $SELECT = 'Select Payment';
    public static $CHANGE = 'Change Payment';
    public static $PAYMENT = 'PAYMENT';
    public static $METHOD = 'PAYMENT_METHOD';
    public static $ID = 'PAYMENT_ID';
    public static $NUMBER = 'PAYMENT_NUMBER';
    public static $NAME = 'PAYMENT_NAME';
    public static $TYPE = 'PAYMENT_TYPE';
    public static $EXPIRATION = 'PAYMENT_EXPIRATION';
    public static $TENDERTYPE = 'PAYMENT_TENDERTYPE';
    public static $TRANSACTIONTYPE = 'PAYMENT_TRANSACTIONTYPE';
    public static $ABA = 'PAYMENT_ABA';
    public static $ACCOUNT = 'PAYMENT_ACCOUNT';
    public static $ACCOUNTTYPE = 'PAYMENT_ACCOUNTTYPE';
    public static $AUTHORIZATIONCODE = 'PAYMENT_AUTHORIZATIONCODE';
    public static $CHECKNUMBER = 'PAYMENT_CHECKNUMBER';
    public static $CHECKTYPE = 'PAYMENT_CHECKTYPE';
    public static $DRIVERSLICENSE = 'PAYMENT_DRIVERSLICENSE';
    public static $MAGNETICINKCHECKREADER = 'PAYMENT_MAGNETICINKCHECKREADER';

    public static function jclinit() {
        if (self::$jci_PaymentData) {
            return;
        }
        self::$jci_PaymentData = true;
    }

    public function initFields_PaymentData() {
        return $this;
    }

    public function jinit_PaymentData_0() {
        $this->jinit_Object_0();
        $this->initFields_PaymentData();
        return $this;
    }
}

\org\allbinary\business\user\commerce\money\payment\PaymentData::jclinit();

