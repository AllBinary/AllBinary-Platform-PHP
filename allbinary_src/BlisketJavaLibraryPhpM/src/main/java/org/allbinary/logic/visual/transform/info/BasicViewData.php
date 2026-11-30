<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\transform\info;

class BasicViewData extends \java\lang\Object_ {
    public $GENERICDIR = null;
    public $USERDIR = null;
    public $ADDRESSDIR = null;
    public $BILLINGADDRESSDIR = null;
    public $SHIPPINGADDRESSDIR = null;
    public $COMMERCEDIR = null;
    public $INVENTORYDIR = null;
    public $BASKETDIR = null;
    public $ITEMDIR = null;
    public $MONEYDIR = null;
    public $SHIPPINGDIR = null;
    public $ORDERDIR = null;
    public $ORDEREMAILDIR = null;
    public $ORDERHISTORYDIR = null;
    public $ORDERREVIEWDIR = null;
    public $PAYMENTDIR = null;
    public $GENERATIONDIR = null;
    public $PRODUCTSDIR = null;
    public $IGNOREXMLXSL = null;
    public $REVIEWORDERVIEWXSL = null;
    public $ORDERVIEWXSL = null;
    public $INVENTORYXSL = null;
    public $BASKETXSL = null;
    public $CHECKOUTBASKETXSL = null;
    public $MINIBASKETXSL = null;
    public $BILLINGADDRESSCHANGEFORMXSL = null;
    public $BILLINGADDRESSINPUTFORMXSL = null;
    public $BILLINGADDRESSVIEWXSL = null;
    public $SHIPPINGADDRESSCHANGEFORMXSL = null;
    public $SHIPPINGADDRESSINPUTFORMXSL = null;
    public $SHIPPINGADDRESSVIEWXSL = null;
    public $NEWTAXADDRESSXSL = null;
    public $EDITTAXADDRESSXSL = null;
    public $SHIPPINGMETHODSXSL = null;
    public $ORDERCUSTOMEREMAILVIEWXSL = null;
    public $ORDERMANAGEREMAILVIEWXSL = null;
    public $EDITCUSTOMERXSL = null;
    public $ORDERHISTORYXSL = null;
    public $PAYMENTVIEWXSL = null;
    public $SUMMARYXSL = null;
    public $PAYMENTGATEWAYOPTIONSXSL = null;
    public $MAKEPAYMENTVIEWXSL = null;
    public static $jci_BasicViewData = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_BasicViewData) {
            return;
        }
        self::$jci_BasicViewData = true;
        self::$instance = (new \org\allbinary\logic\visual\transform\info\BasicViewData())->jinit_BasicViewData_0();
    }

    public function initFields_BasicViewData() {
        $this->GENERICDIR = 'generic/';
        $this->USERDIR = (\JR::s($this->GENERICDIR) . 'user/');
        $this->ADDRESSDIR = (\JR::s($this->USERDIR) . 'address/');
        $this->BILLINGADDRESSDIR = (\JR::s($this->ADDRESSDIR) . 'billing/');
        $this->SHIPPINGADDRESSDIR = (\JR::s($this->ADDRESSDIR) . 'shipping/');
        $this->COMMERCEDIR = (\JR::s($this->USERDIR) . 'commerce/');
        $this->INVENTORYDIR = (\JR::s($this->COMMERCEDIR) . 'inventory/');
        $this->BASKETDIR = (\JR::s($this->INVENTORYDIR) . 'basket/');
        $this->ITEMDIR = (\JR::s($this->INVENTORYDIR) . 'item/');
        $this->MONEYDIR = (\JR::s($this->COMMERCEDIR) . 'money/');
        $this->SHIPPINGDIR = (\JR::s($this->COMMERCEDIR) . 'shipping/');
        $this->ORDERDIR = (\JR::s($this->INVENTORYDIR) . 'order/');
        $this->ORDEREMAILDIR = (\JR::s($this->ORDERDIR) . 'email/');
        $this->ORDERHISTORYDIR = (\JR::s($this->ORDERDIR) . 'history/');
        $this->ORDERREVIEWDIR = (\JR::s($this->ORDERDIR) . 'review/');
        $this->PAYMENTDIR = (\JR::s($this->MONEYDIR) . 'payment/');
        $this->GENERATIONDIR = (\JR::s($this->GENERICDIR) . 'generation/');
        $this->PRODUCTSDIR = (\JR::s($this->GENERICDIR) . 'products/');
        $this->IGNOREXMLXSL = (\JR::s($this->GENERICDIR) . 'ignoreXmlView.xsl');
        $this->REVIEWORDERVIEWXSL = (\JR::s($this->ORDERREVIEWDIR) . 'reviewOrderView.xsl');
        $this->ORDERVIEWXSL = $this->REVIEWORDERVIEWXSL;
        $this->INVENTORYXSL = (\JR::s($this->INVENTORYDIR) . 'inventory.xsl');
        $this->BASKETXSL = (\JR::s($this->BASKETDIR) . 'basket.xsl');
        $this->CHECKOUTBASKETXSL = (\JR::s($this->BASKETDIR) . 'staticBasket.xsl');
        $this->MINIBASKETXSL = (\JR::s($this->BASKETDIR) . 'miniBasket.xsl');
        $this->BILLINGADDRESSCHANGEFORMXSL = (\JR::s($this->BILLINGADDRESSDIR) . 'billingAddressChangeForm.xsl');
        $this->BILLINGADDRESSINPUTFORMXSL = (\JR::s($this->BILLINGADDRESSDIR) . 'billingAddressInputForm.xsl');
        $this->BILLINGADDRESSVIEWXSL = (\JR::s($this->BILLINGADDRESSDIR) . 'billingAddressView.xsl');
        $this->SHIPPINGADDRESSCHANGEFORMXSL = (\JR::s($this->SHIPPINGADDRESSDIR) . 'shippingAddressChangeForm.xsl');
        $this->SHIPPINGADDRESSINPUTFORMXSL = (\JR::s($this->SHIPPINGADDRESSDIR) . 'shippingAddressInputForm.xsl');
        $this->SHIPPINGADDRESSVIEWXSL = (\JR::s($this->SHIPPINGADDRESSDIR) . 'shippingAddressView.xsl');
        $this->NEWTAXADDRESSXSL = (\JR::s($this->SHIPPINGADDRESSDIR) . 'newTaxAddressView.xsl');
        $this->EDITTAXADDRESSXSL = (\JR::s($this->SHIPPINGADDRESSDIR) . 'editTaxAddressView.xsl');
        $this->SHIPPINGMETHODSXSL = (\JR::s($this->SHIPPINGDIR) . 'shippingMethods.xsl');
        $this->ORDERCUSTOMEREMAILVIEWXSL = (\JR::s($this->ORDEREMAILDIR) . 'orderCustomerEmailView.xsl');
        $this->ORDERMANAGEREMAILVIEWXSL = (\JR::s($this->ORDEREMAILDIR) . 'orderManagerEmailView.xsl');
        $this->EDITCUSTOMERXSL = (\JR::s($this->USERDIR) . 'editCustomerInputForm.xsl');
        $this->ORDERHISTORYXSL = (\JR::s($this->ORDERHISTORYDIR) . 'orderHistory.xsl');
        $this->PAYMENTVIEWXSL = (\JR::s($this->PAYMENTDIR) . 'paymentView.xsl');
        $this->SUMMARYXSL = (\JR::s($this->ITEMDIR) . 'summary/summary.xsl');
        $this->PAYMENTGATEWAYOPTIONSXSL = (\JR::s($this->PAYMENTDIR) . 'paymentGatewayOptions.xsl');
        $this->MAKEPAYMENTVIEWXSL = ((\JR::s($this->PAYMENTDIR) . 'invoice/') . 'makePayment.xsl');
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_BasicViewData_0() {
        $this->jinit_Object_0();
        $this->initFields_BasicViewData();
        return $this;
    }
}

\org\allbinary\logic\visual\transform\info\BasicViewData::jclinit();

