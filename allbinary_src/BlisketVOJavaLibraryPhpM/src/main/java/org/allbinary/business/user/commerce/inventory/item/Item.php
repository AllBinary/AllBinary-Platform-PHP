<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\commerce\inventory\item;

class Item extends \org\allbinary\business\user\commerce\inventory\item\BasicItem implements \org\allbinary\business\user\commerce\inventory\item\OrderItemInterface {
    public $group = null;
    public $tax = null;
    public $shippingType = null;
    public $shippingCost = null;
    public $shippedDate = null;
    public $shippingAddress = null;
    public $special = null;
    public static $jci_Item = false;

    public static function jclinit() {
        if (self::$jci_Item) {
            return;
        }
        self::$jci_Item = true;
    }

    public function initFields_Item() {
        return $this;
    }
    public function jinit_Item_1($itemHashMap) {
        $this->jinit_BasicItem_1($itemHashMap);
        $this->initFields_Item();
        $this->setData_1($itemHashMap);
        return $this;
    }
    public function jinit_Item_0() {
        $this->jinit_BasicItem_0();
        $this->initFields_Item();
        $EMPTY = \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
        $this->group = $EMPTY;
        $this->tax = $EMPTY;
        $this->shippingType = $EMPTY;
        $this->shippingCost = $EMPTY;
        $this->shippingAddress = (new \org\allbinary\business\user\address\StreetAddress())->jinit_StreetAddress_0();
        return $this;
    }
    public function setData_1($itemHashMap) {
        $this->group = $itemHashMap->get_1(\org\allbinary\business\user\commerce\shipping\ShippingMethodData::$GROUP);
        $this->tax = $itemHashMap->get_1(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$TAX);
        $this->shippingType = $itemHashMap->get_1(\org\allbinary\business\user\commerce\shipping\ShippingMethodData::$NAME);
        $this->shippingCost = $itemHashMap->get_1(\org\allbinary\business\user\commerce\shipping\ShippingMethodData::$COST);
        $this->shippedDate = $itemHashMap->get_1(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$SHIPPEDDATE);
        $itemHashMap->put_2(\org\allbinary\business\user\address\StreetAddressData::$NAME, $itemHashMap->get_1(\org\allbinary\business\user\address\ShippingAddressData::$NAME));
        $itemHashMap->put_2(\org\allbinary\business\user\address\StreetAddressData::$STREET, $itemHashMap->get_1(\org\allbinary\business\user\address\ShippingAddressData::$STREET));
        $itemHashMap->put_2(\org\allbinary\business\user\address\StreetAddressData::$CITY, $itemHashMap->get_1(\org\allbinary\business\user\address\ShippingAddressData::$CITY));
        $itemHashMap->put_2(\org\allbinary\business\user\address\StreetAddressData::$STATE, $itemHashMap->get_1(\org\allbinary\business\user\address\ShippingAddressData::$STATE));
        $itemHashMap->put_2(\org\allbinary\business\user\address\StreetAddressData::$CODE, $itemHashMap->get_1(\org\allbinary\business\user\address\ShippingAddressData::$CODE));
        $itemHashMap->put_2(\org\allbinary\business\user\address\StreetAddressData::$COUNTRY, $itemHashMap->get_1(\org\allbinary\business\user\address\ShippingAddressData::$COUNTRY));
        $this->shippingAddress = (new \org\allbinary\business\user\address\StreetAddress())->jinit_StreetAddress_1($itemHashMap);
    }
    public function setGroup_1($value) {
        $this->group = $value;
    }
    public function setTax_1($value) {
        $this->tax = $value;
    }
    public function setShippingType_1($value) {
        $this->shippingType = $value;
    }
    public function setShippingCost_1($value) {
        $this->shippingCost = $value;
    }
    public function setShippingAddress_1($value) {
        $this->shippingAddress = $value;
    }
    public function setSpecial_1($value) {
        $this->special = $value;
    }
    public function getGroup_0() {
        return $this->group;
    }
    public function getTax_0() {
        return $this->tax;
    }
    public function getShippingType_0() {
        return $this->shippingType;
    }
    public function getShippingCost_0() {
        return $this->shippingCost;
    }
    public function getShippingAddress_0() {
        return $this->shippingAddress;
    }
    public function getSpecial_0() {
        return $this->special;
    }
    public function toHashMap_0() {
        $hashMap = parent::toHashMap_0();
        $hashMap->put_2(\org\allbinary\business\user\commerce\shipping\ShippingMethodData::$GROUP, $this->group);
        $hashMap->put_2(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$TAX, $this->tax);
        $hashMap->put_2(\org\allbinary\business\user\commerce\shipping\ShippingMethodData::$NAME, $this->shippingType);
        $hashMap->put_2(\org\allbinary\business\user\commerce\shipping\ShippingMethodData::$COST, $this->shippingCost);
        $hashMap->put_2(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$SHIPPEDDATE, $this->shippedDate);
        $hashMap->put_2(\org\allbinary\business\entry\EntryData::getInstance_0()->SPECIAL, $this->special);
        return $hashMap;
    }
}

\org\allbinary\business\user\commerce\inventory\item\Item::jclinit();

