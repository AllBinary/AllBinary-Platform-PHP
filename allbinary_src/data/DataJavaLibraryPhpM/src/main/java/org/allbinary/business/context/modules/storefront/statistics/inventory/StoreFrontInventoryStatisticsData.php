<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\context\modules\storefront\statistics\inventory;

class StoreFrontInventoryStatisticsData extends \java\lang\Object_ {
    public $NAME = null;
    public $NUMBEROFITEMS = null;
    public $TOTALVALUE = null;
    public static $jci_StoreFrontInventoryStatisticsData = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_StoreFrontInventoryStatisticsData) {
            return;
        }
        self::$jci_StoreFrontInventoryStatisticsData = true;
        self::$instance = (new \org\allbinary\business\context\modules\storefront\statistics\inventory\StoreFrontInventoryStatisticsData())->jinit_StoreFrontInventoryStatisticsData_0();
    }

    public function initFields_StoreFrontInventoryStatisticsData() {
        $this->NAME = 'STOREFRONT_INVENTORY_STATISTICS_NAME';
        $this->NUMBEROFITEMS = 'STOREFRONT_INVENTORY_STATISTICS_NUMBER_OF_ITEMS';
        $this->TOTALVALUE = 'STOREFRONT_INVENTORY_STATISTICS_TOTAL_VALUE';
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_StoreFrontInventoryStatisticsData_0() {
        $this->jinit_Object_0();
        $this->initFields_StoreFrontInventoryStatisticsData();
        return $this;
    }
}

\org\allbinary\business\context\modules\storefront\statistics\inventory\StoreFrontInventoryStatisticsData::jclinit();

