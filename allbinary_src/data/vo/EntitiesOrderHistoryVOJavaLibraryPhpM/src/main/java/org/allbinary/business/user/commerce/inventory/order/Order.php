<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\commerce\inventory\order;

class Order extends \java\lang\Object_ implements \org\allbinary\business\user\commerce\inventory\order\OrderInterface, \java\io\Serializable {
    public $basket = null;
    public $paymentMethod = null;
    public $shippingType = null;
    public $storeName = null;
    public $special = null;
    public $id = null;
    public $userComment = null;
    public $userCancelComment = null;
    public $storeComment = null;
    public $storeCancelComment = null;
    public static $jci_Order = false;

    public static function jclinit() {
        if (self::$jci_Order) {
            return;
        }
        self::$jci_Order = true;
    }

    public function initFields_Order() {
        return $this;
    }
    public function jinit_Order_1($basket) {
        $this->jinit_Object_0();
        $this->initFields_Order();
        $this->basket = $basket;
        $this->id = null;
        $this->shippingType = \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
        return $this;
    }
    public function jinit_Order_6($storeName, $basket, $id, $shippingType, $special, $paymentMethod) {
        $this->jinit_Object_0();
        $this->initFields_Order();
        $this->storeName = $storeName;
        $this->basket = $basket;
        $this->id = $id;
        $this->shippingType = $shippingType;
        $this->special = $special;
        $this->paymentMethod = $paymentMethod;
        return $this;
    }
    public function isIdValid_0() {
        if ((((($this->getId_0() === null) || (\JS::compareTo_1($this->getId_0(), \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING) == 0)) || (\JS::length_0($this->getId_0()) > \org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$MAXIDLEN)) || (!\org\allbinary\logic\string\StringValidationUtil::getInstance_0()->isNumber_1($this->getId_0())))) {
            return false;
        }
        return true;
    }
    public function isValid_0() {
        return true;
    }
    public function getIdValidationInfo_0() {
        $EMPTY_STRING = \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
        if ((((($this->getId_0() === null) || (\JS::compareTo_1($this->getId_0(), $EMPTY_STRING) == 0)) || (\JS::length_0($this->getId_0()) > \org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$MAXIDLEN)) || (!\org\allbinary\logic\string\StringValidationUtil::getInstance_0()->isNumber_1($this->getId_0())))) {
            return (('Please enter a valid order Id < ' . (\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$MAXIDLEN)) . ' digits in length.<br>');
        }
        return $EMPTY_STRING;
    }
    public function setShippingMethod_1($shippingType) {
        $this->shippingType = $shippingType;
    }
    public function setPaymentMethod_1($value) {
        $this->paymentMethod = $value;
    }
    public function setSpecial_1($special) {
        $this->special = $special;
    }
    public function setId_1($value) {
        $this->id = $value;
    }
    public function setStoreName_1($value) {
        $this->storeName = $value;
    }
    public function setUserComments_1($value) {
        $this->userComment = $value;
    }
    public function setUserCancelComments_1($value) {
        $this->userCancelComment = $value;
    }
    public function setStoreComments_1($value) {
        $this->storeComment = $value;
    }
    public function setStoreCancelComments_1($value) {
        $this->storeCancelComment = $value;
    }
    public function getBasket_0() {
        return $this->basket;
    }
    public function getShippingMethod_0() {
        return $this->shippingType;
    }
    public function getPaymentMethod_0() {
        return $this->paymentMethod;
    }
    public function getSpecial_0() {
        return $this->special;
    }
    public function getId_0() {
        return $this->id;
    }
    public function getStoreName_0() {
        return $this->storeName;
    }
    public function getUserComments_0() {
        return $this->userComment;
    }
    public function getUserCancelComments_0() {
        return $this->userCancelComment;
    }
    public function getStoreComments_0() {
        return $this->storeComment;
    }
    public function getStoreCancelComments_0() {
        return $this->storeCancelComment;
    }
    public function reviewOrder_1($paymentMethod) {
        return 'Create your own Order.reviewOrder';
    }
    public function viewOrder_1($paymentMethod) {
        return 'Create your own Order.viewOrder';
    }
    public function emailOrder_3($userName, $paymentMethod, $storeFrontInterface) {
        return 'Create your own Order.emailOrder';
    }
    public function toHashMapOrder_0() {
        $hashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        $hashMap->put_2(\org\allbinary\business\user\commerce\money\payment\PaymentData::$METHOD, $this->paymentMethod);
        $hashMap->put_2(\org\allbinary\business\user\commerce\shipping\ShippingMethodData::$NAME, $this->shippingType);
        $hashMap->put_2(\org\allbinary\business\context\modules\storefront\StoreFrontData::getInstance_0()->NAME, $this->storeName);
        $hashMap->put_2(\org\allbinary\business\entry\EntryData::getInstance_0()->SPECIAL, $this->special);
        $hashMap->put_2(\org\allbinary\business\user\commerce\inventory\order\OrderData::$ID, $this->id);
        $hashMap->put_2(\org\allbinary\business\user\commerce\inventory\order\OrderData::$CUSTOMERCOMMENT, $this->userComment);
        $hashMap->put_2(\org\allbinary\business\user\commerce\inventory\order\OrderData::$CUSTOMERCANCELCOMMENT, $this->userCancelComment);
        $hashMap->put_2(\org\allbinary\business\user\commerce\inventory\order\OrderData::$STORECOMMENT, $this->storeComment);
        $hashMap->put_2(\org\allbinary\business\user\commerce\inventory\order\OrderData::$STORECANCELCOMMENT, $this->storeCancelComment);
        return $hashMap;
    }
    public function toXmlNode_1($document) {
        $hashMap = $this->toHashMapOrder_0();
        $keySet = $hashMap->keySet_0();
        $keyArray = $keySet->toArray_0();
        $size = \count($keyArray);
        $node = $document->createElement_1(\org\allbinary\business\user\commerce\inventory\order\OrderData::$ORDER);
        $i = 0;
        for (; ($i < $size); $i = \JR::i32($i + 1)) {
            $name = $keyArray[$i];
            $value = $hashMap->get_1($name);
            $value = \org\allbinary\logic\string\StringUtil::getInstance_0()->getNonNull_1($value);
            $node->appendChild_1(\org\allbinary\data\tree\dom\ModDomHelper::createNameValueNodes_3($document, $name, $value));
        }
        return $node;
    }
}

\org\allbinary\business\user\commerce\inventory\order\Order::jclinit();

