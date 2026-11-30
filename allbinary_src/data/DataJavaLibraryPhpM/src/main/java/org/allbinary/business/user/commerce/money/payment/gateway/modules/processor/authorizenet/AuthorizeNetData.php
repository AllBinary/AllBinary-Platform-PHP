<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\commerce\money\payment\gateway\modules\processor\authorizenet;

class AuthorizeNetData extends \java\lang\Object_ {
    public static $jci_AuthorizeNetData = false;
    public static $X_LOGIN = 'x_login';
    public static $X_TRAN_KEY = 'x_tran_key';
    public static $X_VERSION = 'x_version';
    public static $X_TEST_REQUEST = 'x_test_request';
    public static $X_RELAY_RESPONSE = 'x_relay_response';
    public static $X_DUPLICATE_WINDOW = 'x_duplicate_window';
    public static $X_FIRST_NAME = 'x_first_name';
    public static $X_LAST_NAME = 'x_last_name';
    public static $X_COMPANY = 'x_company';
    public static $X_ADDRESS = 'x_address';
    public static $X_CITY = 'x_city';
    public static $X_STATE = 'x_state';
    public static $X_ZIP = 'x_zip';
    public static $X_COUNTRY = 'x_country';
    public static $X_PHONE = 'x_phone';
    public static $X_FAX = 'x_fax';
    public static $X_CUST_ID = 'x_cust_id';
    public static $X_CUSTOMER_IP = 'x_customer_ip';
    public static $X_CUSTOMER_TAX_ID = 'x_customer_tax_id';
    public static $X_EMAIL_CUSTOMER = 'x_email_customer';
    public static $X_EMAIL = 'x_email';
    public static $X_EMAIL_MERCHANT = 'x_email_merchant';
    public static $X_INVOICE_NUM = 'x_invoice_num';
    public static $X_DESCRIPTION = 'x_description';
    public static $X_SHIP_TO_FIRST_NAME = 'x_ship_to_first_name';
    public static $X_SHIP_TO_LAST_NAME = 'x_ship_to_last_name';
    public static $X_SHIP_TO_COMPANY = 'x_ship_to_company';
    public static $X_SHIP_TO_ADDRESS = 'x_ship_to_address';
    public static $X_SHIP_TO_CITY = 'x_ship_to_city';
    public static $X_SHIP_TO_STATE = 'x_ship_to_state';
    public static $X_SHIP_TO_ZIP = 'x_ship_to_zip';
    public static $X_SHIP_TO_COUNTRY = 'x_ship_to_country';
    public static $X_AMOUNT = 'x_amount';
    public static $X_CURRENCY_CODE = 'x_currency_code';
    public static $X_METHOD = 'x_method';
    public static $X_TYPE = 'x_type';
    public static $X_RECURRING_BILLING = 'x_recurring_billing';
    public static $X_BANK_ABA_CODE = 'x_bank_aba_code';
    public static $X_BANK_ACCT_NUM = 'x_bank_acct_num';
    public static $X_BANK_ACCT_TYPE = 'x_bank_acct_type';
    public static $X_BANK_NAME = 'x_bank_name';
    public static $X_BANK_ACCT_NAME = 'x_bank_acct_name';
    public static $X_ECHECK_TYPE = 'x_echeck_type';
    public static $X_CARD_NUM = 'x_card_num';
    public static $X_EXP_DATE = 'x_exp_date';
    public static $X_CARD_CODE = 'x_card_code';
    public static $X_TRANS_ID = 'x_trans_id';
    public static $X_AUTH_CODE = 'x_auth_code';
    public static $X_PO_NUM = 'x_po_num';
    public static $X_TAX = 'x_tax';
    public static $X_TAX_EXEMPT = 'x_tax_exempt';
    public static $X_FREIGHT = 'x_freight';
    public static $X_DUTY = 'x_duty';

    public static function jclinit() {
        if (self::$jci_AuthorizeNetData) {
            return;
        }
        self::$jci_AuthorizeNetData = true;
    }

    public function initFields_AuthorizeNetData() {
        return $this;
    }
    public function jinit_AuthorizeNetData_0() {
        $this->jinit_Object_0();
        $this->initFields_AuthorizeNetData();
        return $this;
    }
}

\org\allbinary\business\user\commerce\money\payment\gateway\modules\processor\authorizenet\AuthorizeNetData::jclinit();

