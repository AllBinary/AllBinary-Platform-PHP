<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\commerce\shipping;

class ShippingMethodsData extends \java\lang\Object_ {
    public static $jci_ShippingMethodsData = false;
    public static $SHIPPINGMETHODSORDERSUMMARIES = 'SHIPPINGMETHODS_ORDERSUMMARIES';
    public static $SHIPPINGMETHODORDERSUMMARY = 'SHIPPINGMETHOD_ORDERSUMMARY';
    public static $SHIPPINGMETHODS = 'SHIPPINGMETHODS';
    public static $NAME = 'SHIPPINGMETHODS_NAME';
    public static $SHIPPINGCOST = 'SHIPPINGMETHOD_SHIPPINGCOST';
    public static $TAXRATE = 'SHIPPINGMETHOD_TAXRATE';
    public static $SUBTOTAL = 'SHIPPINGMETHOD_SUBTOTAL';
    public static $TAX = 'SHIPPINGMETHOD_TAX';
    public static $TOTAL = 'SHIPPINGMETHOD_TOTAL';

    public static function jclinit() {
        if (self::$jci_ShippingMethodsData) {
            return;
        }
        self::$jci_ShippingMethodsData = true;
    }

    public function initFields_ShippingMethodsData() {
        return $this;
    }

    public function jinit_ShippingMethodsData_0() {
        $this->jinit_Object_0();
        $this->initFields_ShippingMethodsData();
        return $this;
    }
}

\org\allbinary\business\user\commerce\shipping\ShippingMethodsData::jclinit();

