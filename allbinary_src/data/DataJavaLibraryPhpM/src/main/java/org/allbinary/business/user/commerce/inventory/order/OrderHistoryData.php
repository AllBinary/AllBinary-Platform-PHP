<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\commerce\inventory\order;

class OrderHistoryData extends \java\lang\Object_ {
    public static $jci_OrderHistoryData = false;
    public static $MAXIDLEN = 19;
    public static $DATEDELTA = 'DATE_DELTA';
    public static $DATETYPE = 'DATE_TYPE';
    public static $TYPELONG = 'TYPE_LONG';
    public static $TYPECAESAR = 'TYPE_CAESAR';
    public static $TODATE = 'TO_DATE';
    public static $FROMHOUR = 'FROM_HOUR';
    public static $FROMDAY = 'FROM_DAY';
    public static $FROMMONTH = 'FROM_MONTH';
    public static $FROMYEAR = 'FROM_YEAR';
    public static $TOHOUR = 'TO_HOUR';
    public static $TODAY = 'TO_DAY';
    public static $TOMONTH = 'TO_MONTH';
    public static $TOYEAR = 'TO_YEAR';
    public static $ORDERHISTORY = 'ORDERHISTORY';
    public static $SHIPPEDDATE = 'ORDERHISTORY_SHIPPED_DATE';
    public static $ORDERDATE = 'ORDERHISTORY_ORDER_DATE';
    public static $TRANSDATE = 'ORDERHISTORY_TRANS_DATE';
    public static $CANCELDATE = 'ORDERHISTORY_CANCEL_DATE';
    public static $SHIPPEDDATEFORMATTED = 'ORDERHISTORY_SHIPPED_DATE_FORMATTED';
    public static $ORDERDATEFORMATTED = 'ORDERHISTORY_ORDER_DATE_FORMATTED';
    public static $TRANSDATEFORMATTED = 'ORDERHISTORY_TRANS_DATE_FORMATTED';
    public static $CANCELDATEFORMATTED = 'ORDERHISTORY_CANCEL_DATE_FORMATTED';
    public static $SUBTOTAL = 'ORDERHISTORY_SUB_TOTAL';
    public static $SHIPPINGCOST = 'ORDERHISTORY_SHIPPING_COST';
    public static $TAX = 'ORDERHISTORY_TAX';
    public static $TOTAL = 'ORDERHISTORY_TOTAL';
    public static $CANCELINFO = 'ORDERHISTORY_CANCEL_INFO';
    public static $CANCELTYPE = 'ORDERHISTORY_CANCEL_TYPE';
    public static $STATUS = 'ORDERHISTORY_STATUS';
    public static $PREPROCESSINGNAME = 'PREPROCESSING';
    public static $PROCESSINGNAME = 'PROCESSING';
    public static $CANCELLEDNAME = 'CANCELLED';
    public static $PARTIALLYSHIPPEDNAME = 'PARTIALLYSHIPPED';
    public static $SHIPPEDNAME = 'SHIPPED';
    public static $PREPROCESSING = 'Order Preprocessing';
    public static $PROCESSING = 'Order Processing';
    public static $CANCELLED = 'Order Cancelled';
    public static $PARTIALLYSHIPPED = 'Order Partially Shipped';
    public static $SHIPPED = 'Order Shipped';
    public static $SETSTATUS = 'Set Status';

    public static function jclinit() {
        if (self::$jci_OrderHistoryData) {
            return;
        }
        self::$jci_OrderHistoryData = true;
    }

    public function initFields_OrderHistoryData() {
        return $this;
    }

    public function jinit_OrderHistoryData_0() {
        $this->jinit_Object_0();
        $this->initFields_OrderHistoryData();
        return $this;
    }
}

\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::jclinit();

