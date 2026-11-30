<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\commerce\shipping;

class ShippingMethodData extends \java\lang\Object_ {
    public static $jci_ShippingMethodData = false;
    public static $DESCRIPTION = 'SHIPPINGMETHOD_DESCRIPTION';
    public static $DEFAULT = 'SHIPPINGMETHOD_DEFAULT';
    public static $NAME = 'SHIPPINGMETHOD_NAME';
    public static $GROUP = 'SHIPPINGMETHOD_GROUP';
    public static $COST = 'SHIPPINGMETHOD_COST';

    public static function jclinit() {
        if (self::$jci_ShippingMethodData) {
            return;
        }
        self::$jci_ShippingMethodData = true;
    }

    public function initFields_ShippingMethodData() {
        return $this;
    }
    public function jinit_ShippingMethodData_0() {
        $this->jinit_Object_0();
        $this->initFields_ShippingMethodData();
        return $this;
    }
}

\org\allbinary\business\user\commerce\shipping\ShippingMethodData::jclinit();

