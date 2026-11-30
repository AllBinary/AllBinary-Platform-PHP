<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\commerce\money\payment\gateway\modules\processor\echo;

class EchoPaymentGatewayData extends \java\lang\Object_ {
    public static $jci_EchoPaymentGatewayData = false;
    public static $TRANSACTION_TYPE = 'transaction_type';
    public static $MERCHANT_ECHO_ID = 'merchant_echo_id';
    public static $ORDER_TYPE = 'order_type';
    public static $MERCHANT_PIN = 'merchant_pin';
    public static $ISP_ECHO_ID = 'isp_echo_id';
    public static $ISP_PIN = 'isp_pin';
    public static $BILLING_IP_ADDRESS = 'billing_ip_address';
    public static $MERCHANT_EMAIL = 'merchant_email';
    public static $AUTHORIZATION = 'authorization';
    public static $BILLING_PREFIX = 'billing_prefix';
    public static $BILLING_NAME = 'billing_name';
    public static $BILLING_FIRST_NAME = 'billing_first_name';
    public static $BILLING_LAST_NAME = 'billing_last_name';
    public static $BILLING_COMPANY_NAME = 'billing_company_name';
    public static $BILLING_ADDRESS1 = 'billing_address1';
    public static $BILLING_ADDRESS2 = 'billing_address2';
    public static $BILLING_CITY = 'billing_city';
    public static $BILLING_STATE = 'billing_state';
    public static $BILLING_ZIP = 'billing_zip';
    public static $BILLING_COUNTRY = 'billing_country';
    public static $BILLING_PHONE = 'billing_phone';
    public static $BILLING_FAX = 'billing_fax';
    public static $BILLING_EMAIL = 'billing_email';
    public static $CC_NUMBER = 'cc_number';
    public static $CCEXP_MONTH = 'ccexp_month';
    public static $CCEXP_YEAR = 'ccexp_year';
    public static $CNP_RECURRING = 'cnp_recurring';
    public static $cnp_security = 'cnp_security';
    public static $COUNTER = 'counter';
    public static $DEBUG = 'debug';
    public static $EC_ACCOUNT = 'ec_account';
    public static $EC_ACCOUNT_TYPE = 'ec_account_type';
    public static $EC_ADDRESS1 = 'ec_address1';
    public static $EC_ADDRESS2 = 'ec_address2';
    public static $EC_BANK_NAME = 'ec_bank_name';
    public static $EC_CITY = 'ec_city';
    public static $EC_EMAIL = 'ec_email';
    public static $EC_FIRST_NAME = 'ec_first_name';
    public static $EC_ID_COUNTRY = 'ec_id_country';
    public static $EC_ID_EXP_MM = 'ec_id_exp_mm';
    public static $EC_ID_EXP_DD = 'ec_id_exp_dd';
    public static $EC_ID_EXP_YY = 'ec_id_exp_yy';
    public static $EC_ID_NUMBER = 'ec_id_number';
    public static $EC_ID_STATE = 'ec_id_state';
    public static $EC_ID_TYPE = 'ec_id_type';
    public static $EC_LAST_NAME = 'ec_last_name';
    public static $EC_BUSINESS_NAME = 'ec_BUSINESS_NAME';
    public static $EC_LICENSE_NUMBER = 'ec_LICENSE_NUMBER';
    public static $EC_LICENSE_STATE = 'ec_LICENSE_STATE';
    public static $EC_MERCHANT_REF = 'ec_MERCHANT_REF';
    public static $EC_NBDS_CODE = 'ec_NBDS_CODE';
    public static $EC_OTHER_NAME = 'ec_other_name';
    public static $EC_PAYEE = 'ec_payee';
    public static $EC_PAYMENT_TYPE = 'ec_payment_type';
    public static $EC_RT = 'ec_rt';
    public static $EC_SERIAL_NUMBER = 'ec_serial_number';
    public static $EC_STATE = 'ec_state';
    public static $EC_TRANSACTION_DT = 'ec_transaction_dt';
    public static $EC_ZIP = 'ec_zip';
    public static $GRAND_TOTAL = 'grand_total';
    public static $MERCHANT_TRACE_NBR = 'merchant_trace_nbr';
    public static $ORDER_NUMBER = 'order_number';
    public static $ORIGINAL_AMOUNT = 'original_amount';
    public static $ORIGINAL_TRANDATE_MM = 'original_trandate_mm';
    public static $ORIGINAL_TRANDATE_DD = 'original_trandate_dd';
    public static $ORIGINAL_TRANDATE_YYYY = 'original_trandate_yyyy';
    public static $ORIGINAL_REFERENCE = 'original_reference';
    public static $PRODUCT_DESCRIPTION = 'product_description';
    public static $PURCHASE_ORDER_NUMBER = 'purchase_order_number';
    public static $SALES_TAX = 'sales_tax';

    public static function jclinit() {
        if (self::$jci_EchoPaymentGatewayData) {
            return;
        }
        self::$jci_EchoPaymentGatewayData = true;
    }

    public function initFields_EchoPaymentGatewayData() {
        return $this;
    }
    public function jinit_EchoPaymentGatewayData_0() {
        $this->jinit_Object_0();
        $this->initFields_EchoPaymentGatewayData();
        return $this;
    }
}

\org\allbinary\business\user\commerce\money\payment\gateway\modules\processor\echo\EchoPaymentGatewayData::jclinit();

