<?php
// Generated Code Do Not Modify
namespace org\allbinary\data\tables\user\commerce\inventory\order;

class OrderItemsEntity extends \org\allbinary\logic\communication\sql\AbSqlBean implements \org\allbinary\data\tables\user\commerce\inventory\order\OrderItemsEntityInterface {
    public $logUtil = null;
    public $basicItemData = null;
    public $tableName = null;
    public static $jci_OrderItemsEntity = false;

    public static function jclinit() {
        if (self::$jci_OrderItemsEntity) {
            return;
        }
        self::$jci_OrderItemsEntity = true;
    }

    public function initFields_OrderItemsEntity() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->basicItemData = \org\allbinary\business\user\commerce\inventory\item\BasicItemData::getInstance_0();
        $this->tableName = 'orderitems';
        return $this;
    }
    public function jinit_OrderItemsEntity_0() {
        $this->jinit_AbSqlBean_1((new \org\allbinary\business\init\db\HistoryDbInitInfo())->jinit_HistoryDbInitInfo_0());
        $this->initFields_OrderItemsEntity();
        $this->setTableName_1($this->tableName);
        return $this;
    }
    public function insert_2($userName, $order) {
        $vector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        try {
            $basket = $order->getBasket_0();
            $items = $basket->getIds_0();
            $ZERO_STRING = \org\allbinary\data\tables\TableDataFactory::getInstance_0()->ZERO_STRING;
            $EMPTY_STRING = \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
            $inventoryEntity = \org\allbinary\data\tables\user\commerce\inventory\item\InventoryEntityFactory::getInstance_0()->getInventoryEntityInstance_0();
            $itemsArray = $items->toArray_0();
            $itemsSize = \count($itemsArray);
            $i = 0;
            for (; ($i < $itemsSize); $i = \JR::i32($i + 1)) {
                $item = $itemsArray[$i];
                $itemInterface = $inventoryEntity->getItem_1($item);
                $vector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
                $vector->add_1((new \org\allbinary\data\generator\OrderItemIdGenerator())->jinit_OrderItemIdGenerator_0()->getNext_0());
                $vector->add_1($order->getId_0());
                $vector->add_1(\org\allbinary\data\tables\TableDataFactory::getInstance_0()->INTEGER_MAX_VALUE_STRING);
                $vector->add_1($userName);
                $vector->add_1($order->getStoreName_0());
                $vector->add_1($itemInterface->getId_0());
                $vector->add_1(\JV::toString_0($basket->getNumberOf_1($item)));
                $vector->add_1($itemInterface->getNewOrUsed_0());
                $vector->add_1($itemInterface->getSummary_0());
                $vector->add_1($itemInterface->getDistributor_0());
                $vector->add_1($itemInterface->getIdUsedByDistributor_0());
                $vector->add_1($itemInterface->getProducedBy_0());
                $vector->add_1($itemInterface->getProductionDate_0());
                $vector->add_1($itemInterface->getStartProductionDate_0());
                $vector->add_1($itemInterface->getDescription_0());
                $vector->add_1($itemInterface->getKeywords_0());
                $vector->add_1($itemInterface->getCategory_0());
                $vector->add_1($itemInterface->getType_0());
                $vector->add_1($itemInterface->getSmallImage_0());
                $vector->add_1($itemInterface->getMediumImage_0());
                $vector->add_1($itemInterface->getLargeImage_0());
                $vector->add_1($itemInterface->getWeight_0());
                $vector->add_1(\JV::toString_0($itemInterface->getPrice_0()));
                $vector->add_1($itemInterface->getComment_0());
                $vector->add_1($itemInterface->getCustoms_0());
                $vector->add_1($itemInterface->getDownloads_0());
                $vector->add_1($EMPTY_STRING);
                $vector->add_1($EMPTY_STRING);
                $vector->add_1($EMPTY_STRING);
                $vector->add_1($EMPTY_STRING);
                $vector->add_1($EMPTY_STRING);
                $vector->add_1($EMPTY_STRING);
                $vector->add_1($EMPTY_STRING);
                $vector->add_1($EMPTY_STRING);
                $vector->add_1($EMPTY_STRING);
                $vector->add_1($EMPTY_STRING);
                $vector->add_1($EMPTY_STRING);
                $vector->add_1($EMPTY_STRING);
                $vector->add_1($EMPTY_STRING);
                $vector->add_1($ZERO_STRING);
                $vector->add_1($ZERO_STRING);
                $vector->add_1($ZERO_STRING);
                $vector->add_1($ZERO_STRING);
                $this->insert_1($vector);
            }
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->putF_3(('Command Success Added: ' . ($items->size_0())), $this, $this->INSERT);
            }
        } catch (\Throwable $jxN79104) {
            $jcN79104 = \JR::caught($jxN79104);
            if (($jcN79104 instanceof \java\lang\Exception)) {
                $e = $jcN79104;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->put_4(('Command Failed: ' . \JR::s($vector->toString_0())), $this, $this->INSERT, $e);
            }
            } else {
                throw $jxN79104;
            }
        }
    }
    public function setStatus_3($orderId, $groupId, $status) {
        try {
            $whereHashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
            $updateHashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
            $whereHashMap->put_2(\org\allbinary\business\user\commerce\inventory\order\OrderData::$ID, $orderId);
            $whereHashMap->put_2(\org\allbinary\business\user\commerce\shipping\ShippingMethodData::$GROUP, $groupId);
            $updateHashMap->put_2(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$STATUS, $status);
            parent::updateWhere_2($whereHashMap, $updateHashMap);
        } catch (\Throwable $jxN81631) {
            $jcN81631 = \JR::caught($jxN81631);
            if (($jcN81631 instanceof \java\lang\Exception)) {
                $e = $jcN81631;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->put_4($this->commonStrings->FAILURE, $this, 'setStatus', $e);
            }
            } else {
                throw $jxN81631;
            }
        }
    }
    public function isEverythingShipped_1($orderId) {
        try {
            $itemStatusVector = parent::getColumnWhere_3(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$STATUS, \org\allbinary\business\user\commerce\inventory\order\OrderData::$ID, $orderId);
            $size = $itemStatusVector->size_0();
            $index = 0;
            for (; ($index < $size); $index = \JR::i32($index + 1)) {
                $status = $itemStatusVector->get_1($index);
                if ((\JS::compareTo_1($status, \org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$SHIPPED) != 0)) {
                    return false;
                }
            }
            return true;
        } catch (\Throwable $jxN82156) {
            $jcN82156 = \JR::caught($jxN82156);
            if (($jcN82156 instanceof \java\lang\Exception)) {
                $e = $jcN82156;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->put_4($this->commonStrings->FAILURE, $this, 'isEverythingShipped', $e);
            }
            return false;
            } else {
                throw $jxN82156;
            }
        }
    }
    public function getBasketReview_1($orderId) {
        try {
            $basketReview = (new \org\allbinary\business\user\commerce\inventory\basket\BasketReview())->jinit_BasketReview_0();
            $keyValues = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
            $keyValues->put_2(\org\allbinary\business\user\commerce\inventory\order\OrderData::$ID, $orderId);
            $items = parent::getRows_1($keyValues);
            $entryData = \org\allbinary\business\entry\EntryData::getInstance_0();
            if ((($items !== null) && ($items->size_0() > 0))) {
                $EMPTY_STRING = \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
                $itemsArray = $items->toArray_0();
                $itemsSize = \count($itemsArray);
                $i = 0;
                for (; ($i < $itemsSize); $i = \JR::i32($i + 1)) {
                    $itemHashMap = $itemsArray[$i];
                    $itemHashMap->put_2($this->basicItemData->INBASKETS, $EMPTY_STRING);
                    $itemHashMap->put_2($entryData->ENABLE, $EMPTY_STRING);
                    $itemHashMap->put_2($entryData->TIMECREATED, $EMPTY_STRING);
                    $itemHashMap->put_2($entryData->LASTMODIFIED, $EMPTY_STRING);
                    $itemHashMap->put_2($this->basicItemData->GROUPS, $EMPTY_STRING);
                    $itemHashMap->put_2($this->basicItemData->OPTIONS, $EMPTY_STRING);
                    $itemHashMap->put_2($this->basicItemData->PERMISSIONS, $EMPTY_STRING);
                    $itemHashMap->put_2($this->basicItemData->SPECIALS, $EMPTY_STRING);
                    $item = (new \org\allbinary\business\user\commerce\inventory\item\Item())->jinit_Item_1($itemHashMap);
                    $basketReview->addItem_1($item);
                }
                return $basketReview;
            } else {
                return null;
            }
        } catch (\Throwable $jxN82720) {
            $jcN82720 = \JR::caught($jxN82720);
            if (($jcN82720 instanceof \java\lang\Exception)) {
                $e = $jcN82720;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->put_4($this->commonStrings->FAILURE, $this, 'getBasketReview', $e);
            }
            return null;
            } else {
                throw $jxN82720;
            }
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
        $stringBuffer->append_1(\org\allbinary\business\user\commerce\shipping\ShippingMethodData::$GROUP);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_BIG_INT_UNSIGNED_NOT_NULL);
        $stringBuffer->append_1(\org\allbinary\business\user\UserData::$USERNAME);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1(\org\allbinary\business\context\modules\storefront\StoreFrontData::getInstance_0()->NAME);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1($this->basicItemData->ID);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1($this->basicItemData->NUMBER);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1($this->basicItemData->NEWORUSED);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1($this->basicItemData->SUMMARY);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1($this->basicItemData->DISTRIBUTOR);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1($this->basicItemData->IDUSEDBYDISTRIBUTOR);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1($this->basicItemData->PRODUCEDBY);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1($this->basicItemData->PRODUCTIONDATE);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1($this->basicItemData->STARTPRODUCTIONDATE);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1($this->basicItemData->DESCRIPTION);
        $stringBuffer->append_1($this->sqlTypeStrings->BLOB_NOT_NULL);
        $stringBuffer->append_1($this->basicItemData->KEYWORDS);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1($this->basicItemData->CATEGORY);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1($this->basicItemData->TYPE);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1($this->basicItemData->SMALLIMAGE);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1($this->basicItemData->MEDIUMIMAGE);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1($this->basicItemData->LARGEIMAGE);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1($this->basicItemData->WEIGHT);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1($this->basicItemData->PRICE);
        $stringBuffer->append_1(' VARCHAR(20) NOT NULL,');
        $stringBuffer->append_1($this->basicItemData->COMMENT);
        $stringBuffer->append_1($this->sqlTypeStrings->BLOB_NOT_NULL);
        $stringBuffer->append_1($this->basicItemData->CUSTOMS);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_BIG_INT_UNSIGNED_NOT_NULL);
        $stringBuffer->append_1($this->basicItemData->DOWNLOADS);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_BIG_INT_UNSIGNED_NOT_NULL);
        $stringBuffer->append_1(\org\allbinary\business\user\commerce\shipping\ShippingMethodData::$COST);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$TAX);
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
        $stringBuffer->append_1($entryData->SPECIAL);
        $stringBuffer->append_1(' VARCHAR(255) ,');
        $stringBuffer->append_1(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$STATUS);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$CANCELINFO);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$CANCELTYPE);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_CHAR_COLUMN_NOT_NULL);
        $stringBuffer->append_1(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$SHIPPEDDATE);
        $stringBuffer->append_1(' BIGINT(19) UNSIGNED ,');
        $stringBuffer->append_1(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$ORDERDATE);
        $stringBuffer->append_1($this->sqlTypeStrings->MAX_BIG_INT_UNSIGNED_NOT_NULL);
        $stringBuffer->append_1(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$TRANSDATE);
        $stringBuffer->append_1(' BIGINT(19) UNSIGNED ,');
        $stringBuffer->append_1(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$CANCELDATE);
        $stringBuffer->append_1(' BIGINT(19) UNSIGNED ,');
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
    public function insert_1($values) {
        parent::insert_1($values);
    }
}

\org\allbinary\data\tables\user\commerce\inventory\order\OrderItemsEntity::jclinit();

