<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\context\modules\storefront\statistics\orders;

class StoreFrontOrdersStatisticsData extends \java\lang\Object_ {
    public $NAME = null;
    public static $jci_StoreFrontOrdersStatisticsData = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_StoreFrontOrdersStatisticsData) {
            return;
        }
        self::$jci_StoreFrontOrdersStatisticsData = true;
        self::$instance = (new \org\allbinary\business\context\modules\storefront\statistics\orders\StoreFrontOrdersStatisticsData())->jinit_StoreFrontOrdersStatisticsData_0();
    }

    public function initFields_StoreFrontOrdersStatisticsData() {
        $this->NAME = 'STOREFRONT_ORDERS_STATISTICS_NAME';
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_StoreFrontOrdersStatisticsData_0() {
        $this->jinit_Object_0();
        $this->initFields_StoreFrontOrdersStatisticsData();
        return $this;
    }
}

\org\allbinary\business\context\modules\storefront\statistics\orders\StoreFrontOrdersStatisticsData::jclinit();

