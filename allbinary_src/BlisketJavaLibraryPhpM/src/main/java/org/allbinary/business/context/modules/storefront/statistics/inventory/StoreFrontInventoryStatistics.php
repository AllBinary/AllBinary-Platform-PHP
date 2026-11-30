<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\context\modules\storefront\statistics\inventory;

class StoreFrontInventoryStatistics extends \java\lang\Object_ implements \org\allbinary\business\context\modules\storefront\statistics\inventory\StoreFrontInventoryStatisticsInterface {
    public $totalNumberOfItems = 0;
    public $totalInventorySaleValueMoney = null;
    public static $jci_StoreFrontInventoryStatistics = false;

    public static function jclinit() {
        if (self::$jci_StoreFrontInventoryStatistics) {
            return;
        }
        self::$jci_StoreFrontInventoryStatistics = true;
    }

    public function initFields_StoreFrontInventoryStatistics() {
        return $this;
    }
    public function jinit_StoreFrontInventoryStatistics_1($storeFrontInterface) {
        $this->jinit_Object_0();
        $this->initFields_StoreFrontInventoryStatistics();
        $this->totalInventorySaleValueMoney = (new \org\allbinary\business\user\commerce\money\Money())->jinit_Money_0();
        $inventoryEntityInterface = \org\allbinary\data\tables\user\commerce\inventory\item\InventoryEntityFactory::getInstance_0()->getInventoryEntityInstance_0();
        $itemVector = $inventoryEntityInterface->getItems_1($storeFrontInterface);
        $size = $itemVector->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $itemInterface = $itemVector->get_1($index);
            $numberInStock = \JV::intValue_0(\java\lang\Integer::valueOf_1($itemInterface->getNumber_0()));
            $this->totalNumberOfItems = \JR::ladd($this->totalNumberOfItems, $numberInStock);
            $itemPriceMoney = $itemInterface->getPrice_0();
            $itemPriceMoney->multiply_1($numberInStock);
            $this->totalInventorySaleValueMoney->add_1($itemPriceMoney->toString_0());
        }
        return $this;
    }
    public function getNumber_0() {
        return \JR::box('Long', $this->totalNumberOfItems);
    }
    public function getTotal_0() {
        return $this->totalInventorySaleValueMoney;
    }
    public function toHashMap_0() {
        $hashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        $hashMap->put_2(\org\allbinary\business\context\modules\storefront\statistics\inventory\StoreFrontInventoryStatisticsData::getInstance_0()->NUMBEROFITEMS, \JN::toString_0($this->getNumber_0()));
        $hashMap->put_2(\org\allbinary\business\context\modules\storefront\statistics\inventory\StoreFrontInventoryStatisticsData::getInstance_0()->TOTALVALUE, $this->getTotal_0()->toString_0());
        return $hashMap;
    }
    public function toVector_0() {
        return null;
    }
    public function getKey_0() {
        return null;
    }
}

\org\allbinary\business\context\modules\storefront\statistics\inventory\StoreFrontInventoryStatistics::jclinit();

