<?php
// Generated Code Do Not Modify
namespace org\allbinary\data\tables\user\commerce\inventory\order;

class OrderHistoryEntity extends \org\allbinary\logic\communication\sql\AbSqlBean implements \org\allbinary\data\tables\user\commerce\inventory\order\OrderHistoryEntityInterface {
    public $logUtil = null;
    public $tableName = null;
    public static $jci_OrderHistoryEntity = false;

    public static function jclinit() {
        if (self::$jci_OrderHistoryEntity) {
            return;
        }
        self::$jci_OrderHistoryEntity = true;
    }

    public function initFields_OrderHistoryEntity() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->tableName = 'orderhistory';
        return $this;
    }
    public function jinit_OrderHistoryEntity_0() {
        $this->jinit_AbSqlBean_1((new \org\allbinary\business\init\db\HistoryDbInitInfo())->jinit_HistoryDbInitInfo_0());
        $this->initFields_OrderHistoryEntity();
        $this->setTableName_1($this->tableName);
        return $this;
    }
    public function insert_2($userName, $order) {
        $vector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        try {
            $paymentInterface = (new \org\allbinary\data\tables\user\commerce\money\payment\PaymentEntity())->jinit_PaymentEntity_0()->getDefault_1($userName);
            $billingAddress = (new \org\allbinary\data\tables\user\address\billing\BillingAddressesEntity())->jinit_BillingAddressesEntity_1($userName)->getDefault_0();
            $shippingAddress = (new \org\allbinary\data\tables\user\address\shipping\ShippingAddressesEntity())->jinit_ShippingAddressesEntity_1($userName)->getDefault_0();
            $abeClientInformation = \org\allbinary\logic\system\security\licensing\ServiceClientInformationInterfaceFactory::getInstance_0();
            $storeFrontInterface = \org\allbinary\business\context\modules\storefront\StoreFrontFactory::getInstance_1($order->getStoreName_0());
            $shippingInterface = (new \org\allbinary\business\user\commerce\shipping\ShippingMethods())->jinit_ShippingMethods_2($abeClientInformation, $storeFrontInterface)->getShippingInterface_1($order->getShippingMethod_0());
            $shippingCost = $shippingInterface->getCost_1($order);
            $basketInterface = $order->getBasket_0();
            $subTotal = $basketInterface->getSubTotal_0();
            $taxRate = \org\allbinary\business\user\commerce\money\tax\TaxFactory::getInstance_0()->getInstance_2($abeClientInformation, $storeFrontInterface)->getTaxRate_2($shippingAddress, $storeFrontInterface);
            $tax = (new \org\allbinary\business\user\commerce\money\Money())->jinit_Money_0();
            $total = (new \org\allbinary\business\user\commerce\money\Money())->jinit_Money_0();
            $total->add_1($shippingCost->toString_0());
            $total->add_1($subTotal->toString_0());
            $tax->add_1($total->toString_0());
            $tax->multiply_1($taxRate);
            $total->add_1($tax->toString_0());
            $empty = \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
            $vector->add_1((new \org\allbinary\data\generator\OrderHistoryIdGenerator())->jinit_OrderHistoryIdGenerator_0()->getNext_0());
            $ZERO = \org\allbinary\data\tables\TableDataFactory::getInstance_0()->ZERO_STRING;
            $vector->add_1($order->getId_0());
            $vector->add_1($userName);
            $vector->add_1($order->getStoreName_0());
            $calendar = \java\util\Calendar::getInstance_0();
            $time = \JR::newString(\JN::toString_0(\JR::box('Long', $calendar->getTimeInMillis_0())));
            $vector->add_1($ZERO);
            $vector->add_1($time);
            $vector->add_1($ZERO);
            $vector->add_1($ZERO);
            $vector->add_1(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$PREPROCESSING);
            $vector->add_1($order->getPaymentMethod_0());
            if (($paymentInterface !== null)) {
                $vector->add_1($paymentInterface->getName_0());
                $vector->add_1($paymentInterface->getType_0());
                $vector->add_1($paymentInterface->getExpiration_0());
                $random = (new \java\util\Random())->jinit_Random_0()->nextInt_1(\org\allbinary\logic\control\crypt\SuperCrypt::$KEYMAX);
                $vector->add_1((new \org\allbinary\logic\control\crypt\SuperCrypt())->jinit_SuperCrypt_1($random)->encrypt_1($paymentInterface->getNumber_0()));
                $vector->add_1(\JN::toString_0(\JR::box('Integer', $random)));
            } else {
                $vector->add_1($empty);
                $vector->add_1($empty);
                $vector->add_1($empty);
                $vector->add_1($empty);
                $vector->add_1($ZERO);
            }
            if (($billingAddress !== null)) {
                $vector->add_1($billingAddress->getName_0());
                $vector->add_1($billingAddress->getStreet_0());
                $vector->add_1($billingAddress->getCity_0());
                $vector->add_1($billingAddress->getState_0());
                $vector->add_1($billingAddress->getCode_0());
                $vector->add_1($billingAddress->getCountry_0());
            } else {
                $vector->add_1($empty);
                $vector->add_1($empty);
                $vector->add_1($empty);
                $vector->add_1($empty);
                $vector->add_1($empty);
                $vector->add_1($empty);
            }
            if (($shippingAddress !== null)) {
                $vector->add_1($shippingAddress->getName_0());
                $vector->add_1($shippingAddress->getStreet_0());
                $vector->add_1($shippingAddress->getCity_0());
                $vector->add_1($shippingAddress->getState_0());
                $vector->add_1($shippingAddress->getCode_0());
                $vector->add_1($shippingAddress->getCountry_0());
            } else {
                $vector->add_1($empty);
                $vector->add_1($empty);
                $vector->add_1($empty);
                $vector->add_1($empty);
                $vector->add_1($empty);
                $vector->add_1($empty);
            }
            $vector->add_1($order->getShippingMethod_0());
            $vector->add_1($subTotal->toString_0());
            $vector->add_1($shippingCost->toString_0());
            $vector->add_1($tax->toString_0());
            $vector->add_1($total->toString_0());
            $vector->add_1($order->getSpecial_0());
            $vector->add_1($order->getUserComments_0());
            $vector->add_1($order->getUserCancelComments_0());
            $vector->add_1($order->getStoreComments_0());
            $vector->add_1($order->getStoreCancelComments_0());
            $this->insert_1($vector);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->putF_3($this->commonStrings->SUCCESS, $this, $this->INSERT);
            }
        } catch (\Throwable $jxN80716) {
            $jcN80716 = \JR::caught($jxN80716);
            if (($jcN80716 instanceof \java\lang\Exception)) {
                $e = $jcN80716;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->put_4(('Command Failed: ' . \JR::str($vector)), $this, $this->INSERT, $e);
            }
            } else {
                throw $jxN80716;
            }
        }
    }
    public function insert_1($values) {
        try {
            parent::insert_1($values);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->putF_3($this->commonStrings->SUCCESS, $this, $this->INSERT);
            }
        } catch (\Throwable $jxN84430) {
            $jcN84430 = \JR::caught($jxN84430);
            if (($jcN84430 instanceof \java\lang\Exception)) {
                $e = $jcN84430;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->put_4($this->commonStrings->FAILURE, $this, $this->INSERT, $e);
            }
            } else {
                throw $jxN84430;
            }
        }
    }
    public function setStatus_2($orderId, $status) {
        try {
            $calendar = \java\util\Calendar::getInstance_0();
            $time = \JR::newString(\JN::toString_0(\JR::box('Long', $calendar->getTimeInMillis_0())));
            $updateHashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
            $updateHashMap->put_2(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$STATUS, $status);
            if ((\JS::compareTo_1($status, \org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$CANCELLED) == 0)) {
                $updateHashMap->put_2(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$CANCELDATE, $time);
            } else if ((\JS::compareTo_1($status, \org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$SHIPPED) == 0)) {
                $updateHashMap->put_2(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$SHIPPEDDATE, $time);
            }
            parent::updateWhere_3(\org\allbinary\business\user\commerce\inventory\order\OrderData::$ID, $orderId, $updateHashMap);
        } catch (\Throwable $jxN84788) {
            $jcN84788 = \JR::caught($jxN84788);
            if (($jcN84788 instanceof \java\lang\Exception)) {
                $e = $jcN84788;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->put_4($this->commonStrings->FAILURE, $this, 'setStatus', $e);
            }
            } else {
                throw $jxN84788;
            }
        }
    }
    public function setPaymentMethod_2($orderId, $paymentMethod) {
        try {
            $calendar = \java\util\Calendar::getInstance_0();
            $time = \JR::newString(\JN::toString_0(\JR::box('Long', $calendar->getTimeInMillis_0())));
            $updateHashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
            $updateHashMap->put_2(\org\allbinary\business\user\commerce\money\payment\PaymentData::$METHOD, $paymentMethod);
            $updateHashMap->put_2(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$TRANSDATE, $time);
            parent::updateWhere_3(\org\allbinary\business\user\commerce\inventory\order\OrderData::$ID, $orderId, $updateHashMap);
        } catch (\Throwable $jxN85491) {
            $jcN85491 = \JR::caught($jxN85491);
            if (($jcN85491 instanceof \java\lang\Exception)) {
                $e = $jcN85491;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->put_4($this->commonStrings->FAILURE, $this, 'setPaymentMethod', $e);
            }
            } else {
                throw $jxN85491;
            }
        }
    }
    public function getStoreOrders_1($storeFrontInterface) {
        $orderReviewVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $whereHashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        $whereHashMap->put_2(\org\allbinary\business\context\modules\storefront\StoreFrontData::getInstance_0()->NAME, $storeFrontInterface->getName_0());
        $orderHashMapVector = parent::getRows_1($whereHashMap);
        $size = $orderHashMapVector->size_0();
        $i = 0;
        for (; ($i < $size); $i = \JR::i32($i + 1)) {
            $orderReviewHashMap = $orderHashMapVector->get_1($i);
            $orderReview = (new \org\allbinary\business\user\commerce\inventory\order\OrderHistory())->jinit_OrderHistory_2((new \org\allbinary\business\user\commerce\inventory\basket\Basket())->jinit_Basket_0(), $orderReviewHashMap);
            $orderReviewVector->add_1($orderReview);
        }
        return $orderReviewVector;
    }
    public function getOrders_1($userName) {
        $orderReviewVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $whereHashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        $whereHashMap->put_2(\org\allbinary\business\user\UserData::$USERNAME, $userName);
        $orderHashMapVector = parent::getRows_1($whereHashMap);
        $size = $orderHashMapVector->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $orderReviewHashMap = $orderHashMapVector->get_1($index);
            $orderReview = (new \org\allbinary\business\user\commerce\inventory\order\OrderHistory())->jinit_OrderHistory_2((new \org\allbinary\business\user\commerce\inventory\basket\Basket())->jinit_Basket_0(), $orderReviewHashMap);
            $orderReviewVector->add_1($orderReview);
        }
        return $orderReviewVector;
    }
    public function getOrders_3($status, $fromDate, $toDate) {
        $orderReviewVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $whereHashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        $whereHashMap->put_2(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$STATUS, $status);
        $orderHashMapVector = parent::getRowsWhereBetween_4($whereHashMap, \org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$ORDERDATE, $fromDate, $toDate);
        $size = $orderHashMapVector->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $orderReviewHashMap = $orderHashMapVector->get_1($index);
            $orderReview = (new \org\allbinary\business\user\commerce\inventory\order\OrderHistory())->jinit_OrderHistory_2((new \org\allbinary\business\user\commerce\inventory\basket\Basket())->jinit_Basket_0(), $orderReviewHashMap);
            $orderReviewVector->add_1($orderReview);
        }
        return $orderReviewVector;
    }
    public function getOrders_2($fromDate, $toDate) {
        $orderReviewVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $orderHashMapVector = parent::getRowsWhereBetween_3(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$ORDERDATE, $fromDate, $toDate);
        $size = $orderHashMapVector->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $orderReviewHashMap = $orderHashMapVector->get_1($index);
            $orderReview = (new \org\allbinary\business\user\commerce\inventory\order\OrderHistory())->jinit_OrderHistory_2((new \org\allbinary\business\user\commerce\inventory\basket\Basket())->jinit_Basket_0(), $orderReviewHashMap);
            $orderReviewVector->add_1($orderReview);
        }
        return $orderReviewVector;
    }
    public function getOrder_1($id) {
        $whereHashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        $whereHashMap->put_2(\org\allbinary\business\user\commerce\inventory\order\OrderData::$ID, $id);
        $orderReviewHashMap = parent::getRow_1($whereHashMap);
        if (($orderReviewHashMap !== null)) {
            $orderHistory = (new \org\allbinary\business\user\commerce\inventory\order\OrderHistory())->jinit_OrderHistory_2((new \org\allbinary\business\user\commerce\inventory\basket\Basket())->jinit_Basket_0(), $orderReviewHashMap);
            return $orderHistory;
        } else {
            return null;
        }
    }
    public function createTableStatement_0() {
        $entryData = \org\allbinary\business\entry\EntryData::getInstance_0();
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1('CREATE TABLE ');
        $stringBuffer->append_1($this->tableName);
        $stringBuffer->append_1(' (');
        $stringBuffer->append_1($entryData->ID);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_BIG_INT_UNSIGNED_NOT_NULL);
        $stringBuffer->append_1(\org\allbinary\business\user\commerce\inventory\order\OrderData::$ID);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_BIG_INT_UNSIGNED_NOT_NULL);
        $stringBuffer->append_1(\org\allbinary\business\user\UserData::$USERNAME);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1(\org\allbinary\business\context\modules\storefront\StoreFrontData::getInstance_0()->NAME);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$SHIPPEDDATE);
        $stringBuffer->append_1(' BIGINT(19) UNSIGNED ,');
        $stringBuffer->append_1(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$ORDERDATE);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_BIG_INT_UNSIGNED_NOT_NULL);
        $stringBuffer->append_1(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$TRANSDATE);
        $stringBuffer->append_1(' BIGINT(19) UNSIGNED ,');
        $stringBuffer->append_1(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$CANCELDATE);
        $stringBuffer->append_1(' BIGINT(19) UNSIGNED ,');
        $stringBuffer->append_1(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$STATUS);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1(\org\allbinary\business\user\commerce\money\payment\PaymentData::$METHOD);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1(\org\allbinary\business\user\commerce\money\payment\PaymentData::$NAME);
        $stringBuffer->append_1(' VARCHAR(255) ,');
        $stringBuffer->append_1(\org\allbinary\business\user\commerce\money\payment\PaymentData::$TYPE);
        $stringBuffer->append_1(' VARCHAR(255) ,');
        $stringBuffer->append_1(\org\allbinary\business\user\commerce\money\payment\PaymentData::$EXPIRATION);
        $stringBuffer->append_1(' VARCHAR(255) ,');
        $stringBuffer->append_1(\org\allbinary\business\user\commerce\money\payment\PaymentData::$NUMBER);
        $stringBuffer->append_1(' VARCHAR(255) ,');
        $stringBuffer->append_1($entryData->ENCRYPTION);
        $stringBuffer->append_1(' BIGINT(19) UNSIGNED ,');
        $stringBuffer->append_1(\org\allbinary\business\user\address\BillingAddressData::$NAME);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1(\org\allbinary\business\user\address\BillingAddressData::$STREET);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1(\org\allbinary\business\user\address\BillingAddressData::$CITY);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1(\org\allbinary\business\user\address\BillingAddressData::$STATE);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1(\org\allbinary\business\user\address\BillingAddressData::$CODE);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1(\org\allbinary\business\user\address\BillingAddressData::$COUNTRY);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1(\org\allbinary\business\user\address\ShippingAddressData::$NAME);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1(\org\allbinary\business\user\address\ShippingAddressData::$STREET);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1(\org\allbinary\business\user\address\ShippingAddressData::$CITY);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1(\org\allbinary\business\user\address\ShippingAddressData::$STATE);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1(\org\allbinary\business\user\address\ShippingAddressData::$CODE);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1(\org\allbinary\business\user\address\ShippingAddressData::$COUNTRY);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1(\org\allbinary\business\user\commerce\shipping\ShippingMethodData::$NAME);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$SUBTOTAL);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$SHIPPINGCOST);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$TAX);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$TOTAL);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1($entryData->SPECIAL);
        $stringBuffer->append_1(' VARCHAR(255) ,');
        $stringBuffer->append_1(\org\allbinary\business\user\commerce\inventory\order\OrderData::$CUSTOMERCOMMENT);
        $stringBuffer->append_1($this->sqlTypeStrings->BLOB_NOT_NULL);
        $stringBuffer->append_1(\org\allbinary\business\user\commerce\inventory\order\OrderData::$CUSTOMERCANCELCOMMENT);
        $stringBuffer->append_1($this->sqlTypeStrings->BLOB_NOT_NULL);
        $stringBuffer->append_1(\org\allbinary\business\user\commerce\inventory\order\OrderData::$STORECOMMENT);
        $stringBuffer->append_1($this->sqlTypeStrings->BLOB_NOT_NULL);
        $stringBuffer->append_1(\org\allbinary\business\user\commerce\inventory\order\OrderData::$STORECANCELCOMMENT);
        $stringBuffer->append_1($this->sqlTypeStrings->BLOB_NOT_NULL);
        $stringBuffer->append_1('PRIMARY KEY(');
        $stringBuffer->append_1($entryData->ID);
        $stringBuffer->append_1(') )');
        return $stringBuffer->toString_0();
    }
    public function createTable_0() {
        return parent::createTable_1($this->createTableStatement_0());
    }
    public function dropTable_0() {
        return parent::dropTable_0();
    }
    public function update_2($whereHashMap, $orderHashMap) {
        try {
            $this->updateWhere_2($whereHashMap, $orderHashMap);
        } catch (\Throwable $jxN91833) {
            $jcN91833 = \JR::caught($jxN91833);
            if (($jcN91833 instanceof \java\lang\Exception)) {
                $e = $jcN91833;
            throw \JR::t($e);
            } else {
                throw $jxN91833;
            }
        }
    }
}

\org\allbinary\data\tables\user\commerce\inventory\order\OrderHistoryEntity::jclinit();

