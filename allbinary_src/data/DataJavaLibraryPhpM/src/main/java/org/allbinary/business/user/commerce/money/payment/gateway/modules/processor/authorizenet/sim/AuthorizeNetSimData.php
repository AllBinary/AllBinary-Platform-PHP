<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\commerce\money\payment\gateway\modules\processor\authorizenet\sim;

class AuthorizeNetSimData extends \java\lang\Object_ {
    public static $jci_AuthorizeNetSimData = false;
    public static $X_FP_HASH = 'x_fp_hash';
    public static $X_FP_SEQUENCE = 'x_fp_sequence';
    public static $X_FP_TIMESTAMP = 'x_fp_timestamp';
    public static $X_SHOW_FORM = 'x_show_form';
    public static $X_HEADER_HTML_PAYMENT_FORM = 'x_header_html_payment_form';
    public static $X_FOOTER_HTML_PAYMENT_FORM = 'x_footer_html_payment_form';
    public static $X_HEADER_HTML_RECEIPT = 'x_header_html_receipt';
    public static $X_FOOTER_HTML_RECEIPT = 'x_footer_html_receipt';
    public static $X_RECEIPT_LINK_TEXT = 'x_receipt_link_text';
    public static $X_RECEIPT_LINK_URL = 'x_receipt_link_url';
    public static $X_LOGO_URL = 'x_logo_url';
    public static $X_BACKGROUND_URL = 'x_background_url';
    public static $X_COLOR_BACKGROUND = 'x_color_background';
    public static $X_COLOR_LINK = 'x_color_link';
    public static $X_COLOR_TEXT = 'x_color_text';
    public static $X_RELAY_URL = 'x_relay_url';

    public static function jclinit() {
        if (self::$jci_AuthorizeNetSimData) {
            return;
        }
        self::$jci_AuthorizeNetSimData = true;
    }

    public function initFields_AuthorizeNetSimData() {
        return $this;
    }
    public function jinit_AuthorizeNetSimData_0() {
        $this->jinit_Object_0();
        $this->initFields_AuthorizeNetSimData();
        return $this;
    }
}

\org\allbinary\business\user\commerce\money\payment\gateway\modules\processor\authorizenet\sim\AuthorizeNetSimData::jclinit();

