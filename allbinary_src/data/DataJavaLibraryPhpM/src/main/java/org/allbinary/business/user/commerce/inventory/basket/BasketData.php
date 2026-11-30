<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\commerce\inventory\basket;

class BasketData extends \java\lang\Object_ {
    public static $jci_BasketData = false;
    public static $BASKET = 'BASKET';
    public static $NAME = 'NAME';
    public static $BASKETREVIEW = 'BASKET_REVIEW';
    public static $TOTALWEIGHT = 'BASKET_TOTALWEIGTH';
    public static $ITEMTOTAL = 'BASKET_ITEMTOTAL';
    public static $ITEMTOTALINBASKET = 'BASKET_ITEMTOTALINBASKET';
    public static $SUBTOTAL = 'BASKET_SUBTOTAL';
    public static $ISEMPTY = 'BASKET_ISEMPTY';
    public static $INSERT = 'BASKET_INSERT';
    public static $DELETE = 'BASKET_DELETE';
    public static $ADJUST = 'BASKET_ADJUST';

    public static function jclinit() {
        if (self::$jci_BasketData) {
            return;
        }
        self::$jci_BasketData = true;
    }

    public function initFields_BasketData() {
        return $this;
    }
    public function jinit_BasketData_0() {
        $this->jinit_Object_0();
        $this->initFields_BasketData();
        return $this;
    }
}

\org\allbinary\business\user\commerce\inventory\basket\BasketData::jclinit();

