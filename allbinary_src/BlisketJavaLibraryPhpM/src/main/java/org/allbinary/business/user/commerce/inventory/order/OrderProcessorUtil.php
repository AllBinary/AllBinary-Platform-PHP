<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\commerce\inventory\order;

class OrderProcessorUtil extends \java\lang\Object_ {
    public $ORDER_PROCESSED = null;
    public static $jci_OrderProcessorUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_OrderProcessorUtil) {
            return;
        }
        self::$jci_OrderProcessorUtil = true;
        self::$instance = (new \org\allbinary\business\user\commerce\inventory\order\OrderProcessorUtil())->jinit_OrderProcessorUtil_0();
    }

    public function initFields_OrderProcessorUtil() {
        $this->ORDER_PROCESSED = 'Order Processed';
        return $this;
    }

    public function jinit_OrderProcessorUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_OrderProcessorUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function process_2($userName, $order) {
        $orderItems = (new \org\allbinary\data\tables\user\commerce\inventory\order\OrderItemsEntity())->jinit_OrderItemsEntity_0();
        $orderHistory = (new \org\allbinary\data\tables\user\commerce\inventory\order\OrderHistoryEntity())->jinit_OrderHistoryEntity_0();
        $order->setId_1((new \org\allbinary\data\generator\OrderIdGenerator())->jinit_OrderIdGenerator_0()->getNext_0());
        $orderItems->insert_2($userName, $order);
        $orderHistory->insert_2($userName, $order);
        return $this->ORDER_PROCESSED;
    }
}

\org\allbinary\business\user\commerce\inventory\order\OrderProcessorUtil::jclinit();

