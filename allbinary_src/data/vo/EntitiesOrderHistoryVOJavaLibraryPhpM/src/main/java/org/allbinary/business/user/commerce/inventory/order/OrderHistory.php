<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\commerce\inventory\order;

class OrderHistory extends \org\allbinary\business\user\commerce\inventory\order\Order implements \org\allbinary\business\user\commerce\inventory\order\OrderHistoryInterface {
    public $userName = null;
    public $shippingAddress = null;
    public $billingAddress = null;
    public $payment = null;
    public $shipDate = null;
    public $orderDate = null;
    public $transDate = null;
    public $cancelDate = null;
    public $status = null;
    public $subTotal = null;
    public $shippingCost = null;
    public $taxes = null;
    public $total = null;
    public static $jci_OrderHistory = false;

    public static function jclinit() {
        if (self::$jci_OrderHistory) {
            return;
        }
        self::$jci_OrderHistory = true;
    }

    public function initFields_OrderHistory() {
        return $this;
    }
    public function jinit_OrderHistory_1($basketInterface) {
        $this->jinit_Order_1($basketInterface);
        $this->initFields_OrderHistory();
        return $this;
    }
    public function jinit_OrderHistory_2_BasketInterface_OrderHistory($basketInterface, $orderHistory) {
        $this->jinit_Order_6($orderHistory->getStoreName_0(), $basketInterface, $orderHistory->getId_0(), $orderHistory->getShippingMethod_0(), $orderHistory->getSpecial_0(), $orderHistory->getPaymentMethod_0());
        $this->initFields_OrderHistory();
        $this->userName = $orderHistory->getUserName_0();
        $this->shippingAddress = $orderHistory->getShippingAddress_0();
        $this->billingAddress = $orderHistory->getBillingAddress_0();
        $this->payment = $orderHistory->getPaymentInfo_0();
        $this->shipDate = $orderHistory->getShipDate_0();
        $this->orderDate = $orderHistory->getOrderDate_0();
        $this->transDate = $orderHistory->getTransDate_0();
        $this->cancelDate = $orderHistory->getCancelDate_0();
        $this->status = $orderHistory->getStatus_0();
        $this->subTotal = $orderHistory->getSubTotal_0();
        $this->shippingCost = $orderHistory->getShippingCost_0();
        $this->taxes = $orderHistory->getTaxes_0();
        $this->total = $orderHistory->getTotal_0();
        parent::setUserComments_1($orderHistory->getUserComments_0());
        parent::setUserCancelComments_1($orderHistory->getUserCancelComments_0());
        parent::setStoreComments_1($orderHistory->getStoreComments_0());
        parent::setStoreCancelComments_1($orderHistory->getStoreCancelComments_0());
        return $this;
    }
    public function jinit_OrderHistory_2_BasketInterface_HashMap($basketInterface, $orderHistoryHashMap) {
        $this->jinit_Order_6($orderHistoryHashMap->get_1(\org\allbinary\business\context\modules\storefront\StoreFrontData::getInstance_0()->NAME), $basketInterface, $orderHistoryHashMap->get_1(\org\allbinary\business\user\commerce\inventory\order\OrderData::$ID), $orderHistoryHashMap->get_1(\org\allbinary\business\user\commerce\shipping\ShippingMethodData::$NAME), $orderHistoryHashMap->get_1(\org\allbinary\business\entry\EntryData::getInstance_0()->SPECIAL), $orderHistoryHashMap->get_1(\org\allbinary\business\user\commerce\money\payment\PaymentData::$METHOD));
        $this->initFields_OrderHistory();
        $this->shippingAddress = (new \org\allbinary\business\user\address\StreetAddress())->jinit_StreetAddress_6($orderHistoryHashMap->get_1(\org\allbinary\business\user\address\ShippingAddressData::$NAME), $orderHistoryHashMap->get_1(\org\allbinary\business\user\address\ShippingAddressData::$STREET), $orderHistoryHashMap->get_1(\org\allbinary\business\user\address\ShippingAddressData::$CITY), $orderHistoryHashMap->get_1(\org\allbinary\business\user\address\ShippingAddressData::$STATE), $orderHistoryHashMap->get_1(\org\allbinary\business\user\address\ShippingAddressData::$CODE), $orderHistoryHashMap->get_1(\org\allbinary\business\user\address\ShippingAddressData::$COUNTRY));
        $this->billingAddress = (new \org\allbinary\business\user\address\StreetAddress())->jinit_StreetAddress_6($orderHistoryHashMap->get_1(\org\allbinary\business\user\address\BillingAddressData::$NAME), $orderHistoryHashMap->get_1(\org\allbinary\business\user\address\BillingAddressData::$STREET), $orderHistoryHashMap->get_1(\org\allbinary\business\user\address\BillingAddressData::$CITY), $orderHistoryHashMap->get_1(\org\allbinary\business\user\address\BillingAddressData::$STATE), $orderHistoryHashMap->get_1(\org\allbinary\business\user\address\BillingAddressData::$CODE), $orderHistoryHashMap->get_1(\org\allbinary\business\user\address\BillingAddressData::$COUNTRY));
        $this->payment = (new \org\allbinary\business\user\commerce\money\payment\Payment())->jinit_Payment_1($orderHistoryHashMap);
        $this->userName = $orderHistoryHashMap->get_1(\org\allbinary\business\user\UserData::$USERNAME);
        $this->orderDate = $orderHistoryHashMap->get_1(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$ORDERDATE);
        $this->shipDate = $orderHistoryHashMap->get_1(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$SHIPPEDDATE);
        $this->transDate = $orderHistoryHashMap->get_1(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$TRANSDATE);
        $this->cancelDate = $orderHistoryHashMap->get_1(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$CANCELDATE);
        $this->status = $orderHistoryHashMap->get_1(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$STATUS);
        $this->subTotal = (new \org\allbinary\business\user\commerce\money\Money())->jinit_Money_1($orderHistoryHashMap->get_1(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$SUBTOTAL));
        $this->total = (new \org\allbinary\business\user\commerce\money\Money())->jinit_Money_1($orderHistoryHashMap->get_1(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$TOTAL));
        $this->shippingCost = (new \org\allbinary\business\user\commerce\money\Money())->jinit_Money_1($orderHistoryHashMap->get_1(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$SHIPPINGCOST));
        $this->taxes = (new \org\allbinary\business\user\commerce\money\Money())->jinit_Money_1($orderHistoryHashMap->get_1(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$TAX));
        parent::setUserComments_1($orderHistoryHashMap->get_1(\org\allbinary\business\user\commerce\inventory\order\OrderData::$CUSTOMERCOMMENT));
        parent::setUserCancelComments_1($orderHistoryHashMap->get_1(\org\allbinary\business\user\commerce\inventory\order\OrderData::$CUSTOMERCANCELCOMMENT));
        parent::setStoreComments_1($orderHistoryHashMap->get_1(\org\allbinary\business\user\commerce\inventory\order\OrderData::$STORECOMMENT));
        parent::setStoreCancelComments_1($orderHistoryHashMap->get_1(\org\allbinary\business\user\commerce\inventory\order\OrderData::$STORECANCELCOMMENT));
        return $this;
    }
    public function setUserName_1($value) {
        $this->userName = $value;
    }
    public function setDefaultShippingAddress_1($shippingAddress) {
        $this->shippingAddress = $shippingAddress;
    }
    public function setBillingAddress_1($billingAddress) {
        $this->billingAddress = $billingAddress;
    }
    public function setPaymentInfo_1($payment) {
        $this->payment = $payment;
    }
    public function setShipDate_1($value) {
        $this->shipDate = $value;
    }
    public function setOrderDate_1($value) {
        $this->orderDate = $value;
    }
    public function setTransDate_1($value) {
        $this->transDate = $value;
    }
    public function setCancelDate_1($value) {
        $this->cancelDate = $value;
    }
    public function setStatus_1($value) {
        $this->status = $value;
    }
    public function setSubTotal_1($value) {
        $this->subTotal = $value;
    }
    public function setShippingCost_1($value) {
        $this->shippingCost = $value;
    }
    public function setTaxes_1($value) {
        $this->taxes = $value;
    }
    public function setTotal_1($value) {
        $this->total = $value;
    }
    public function getUserName_0() {
        return $this->userName;
    }
    public function getShippingAddress_0() {
        return $this->shippingAddress;
    }
    public function getBillingAddress_0() {
        return $this->billingAddress;
    }
    public function getPaymentInfo_0() {
        return $this->payment;
    }
    public function getShipDate_0() {
        return $this->shipDate;
    }
    public function getOrderDate_0() {
        return $this->orderDate;
    }
    public function getTransDate_0() {
        return $this->transDate;
    }
    public function getCancelDate_0() {
        return $this->cancelDate;
    }
    public function getStatus_0() {
        return $this->status;
    }
    public function getSubTotal_0() {
        return $this->subTotal;
    }
    public function getShippingCost_0() {
        return $this->shippingCost;
    }
    public function getTaxes_0() {
        return $this->taxes;
    }
    public function getTotal_0() {
        return $this->total;
    }
    public function toHashMap_0() {
        $hashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        $hashMap->put_2(\org\allbinary\business\user\UserData::$USERNAME, $this->userName);
        $hashMap->put_2(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$ORDERDATE, $this->orderDate);
        $hashMap->put_2(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$SHIPPEDDATE, $this->shipDate);
        $hashMap->put_2(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$TRANSDATE, $this->transDate);
        $hashMap->put_2(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$CANCELDATE, $this->cancelDate);
        $hashMap->put_2(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$ORDERDATEFORMATTED, (new \java\util\Date())->jinit_Date_1(\JN::longValue_0(\JR::box('Long', $this->orderDate)))->toString_0());
        $hashMap->put_2(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$SHIPPEDDATEFORMATTED, (new \java\util\Date())->jinit_Date_1(\JN::longValue_0(\JR::box('Long', $this->shipDate)))->toString_0());
        $hashMap->put_2(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$TRANSDATEFORMATTED, (new \java\util\Date())->jinit_Date_1(\JN::longValue_0(\JR::box('Long', $this->transDate)))->toString_0());
        $hashMap->put_2(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$CANCELDATEFORMATTED, (new \java\util\Date())->jinit_Date_1(\JN::longValue_0(\JR::box('Long', $this->cancelDate)))->toString_0());
        $hashMap->put_2(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$STATUS, $this->status);
        $hashMap->put_2(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$SUBTOTAL, $this->subTotal->toString_0());
        $hashMap->put_2(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$TOTAL, $this->total->toString_0());
        $hashMap->put_2(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$SHIPPINGCOST, $this->shippingCost->toString_0());
        $hashMap->put_2(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$TAX, $this->taxes->toString_0());
        return $hashMap;
    }
    public function toXmlNode_1($document) {
        $hashMap = $this->toHashMap_0();
        $keySet = $hashMap->keySet_0();
        $keyArray = $keySet->toArray_0();
        $size = \count($keyArray);
        $node = $document->createElement_1(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$ORDERHISTORY);
        $node->appendChild_1(parent::toXmlNode_1($document));
        $billingAddressNode = $document->createElement_1(\org\allbinary\business\user\address\BillingAddressData::$BILLINGADDRESS);
        $billingAddressNode->appendChild_1($this->billingAddress->toXmlNode_1($document));
        $shippingAddressNode = $document->createElement_1(\org\allbinary\business\user\address\ShippingAddressData::$SHIPPINGADDRESS);
        $shippingAddressNode->appendChild_1($this->shippingAddress->toXmlNode_1($document));
        $node->appendChild_1($billingAddressNode);
        $node->appendChild_1($shippingAddressNode);
        $node->appendChild_1($this->payment->toXmlNode_1($document));
        $i = 0;
        for (; ($i < $size); $i = \JR::i32($i + 1)) {
            $name = $keyArray[$i];
            $value = $hashMap->get_1($name);
            $value = \org\allbinary\logic\string\StringUtil::getInstance_0()->getNonNull_1($value);
            $node->appendChild_1(\org\allbinary\data\tree\dom\ModDomHelper::createNameValueNodes_3($document, $name, $value));
        }
        return $node;
    }
    public function getPaymentMethod_0() {
        return parent::getPaymentMethod_0();
    }
    public function jinit_OrderHistory_2($a1, $a2) {
        if (\JR::isA($a1, 'BasketInterface') && \JR::isA($a2, 'OrderHistory')) {
            return $this->jinit_OrderHistory_2_BasketInterface_OrderHistory($a1, $a2);
        }
        if (\JR::isA($a1, 'BasketInterface') && \JR::isA($a2, 'HashMap')) {
            return $this->jinit_OrderHistory_2_BasketInterface_HashMap($a1, $a2);
        }
        return $this->jinit_OrderHistory_2_BasketInterface_OrderHistory($a1, $a2);
    }
}

\org\allbinary\business\user\commerce\inventory\order\OrderHistory::jclinit();

