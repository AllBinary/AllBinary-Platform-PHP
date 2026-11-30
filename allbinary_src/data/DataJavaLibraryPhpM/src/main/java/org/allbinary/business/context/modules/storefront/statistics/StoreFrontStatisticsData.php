<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\context\modules\storefront\statistics;

class StoreFrontStatisticsData extends \java\lang\Object_ {
    public $NAME = null;
    public static $jci_StoreFrontStatisticsData = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_StoreFrontStatisticsData) {
            return;
        }
        self::$jci_StoreFrontStatisticsData = true;
        self::$instance = (new \org\allbinary\business\context\modules\storefront\statistics\StoreFrontStatisticsData())->jinit_StoreFrontStatisticsData_0();
    }

    public function initFields_StoreFrontStatisticsData() {
        $this->NAME = 'STOREFRONT_STATISTICS_NAME';
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_StoreFrontStatisticsData_0() {
        $this->jinit_Object_0();
        $this->initFields_StoreFrontStatisticsData();
        return $this;
    }
}

\org\allbinary\business\context\modules\storefront\statistics\StoreFrontStatisticsData::jclinit();

