<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\commerce\inventory\order;

class OrderData extends \java\lang\Object_ {
    public static $jci_OrderData = false;
    public static $ORDERS = 'ORDERS';
    public static $ORDER = 'ORDER';
    public static $ID = 'ORDER_ID';
    public static $CUSTOMERCOMMENT = 'ORDER_CUSTOMER_COMMENT';
    public static $CUSTOMERCANCELCOMMENT = 'ORDER_CUSTOMER_CANCEL_COMMENT';
    public static $STORECOMMENT = 'ORDER_STORE_COMMENT';
    public static $STORECANCELCOMMENT = 'ORDER_STORE_CANCEL_COMMENT';

    public static function jclinit() {
        if (self::$jci_OrderData) {
            return;
        }
        self::$jci_OrderData = true;
    }

    public function initFields_OrderData() {
        return $this;
    }

    public function jinit_OrderData_0() {
        $this->jinit_Object_0();
        $this->initFields_OrderData();
        return $this;
    }
}

\org\allbinary\business\user\commerce\inventory\order\OrderData::jclinit();

