<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\context\modules\storefront\statistics\advertisements;

class StoreFrontAdvertisementsStatisticsData extends \java\lang\Object_ {
    public $NAME = null;
    public static $jci_StoreFrontAdvertisementsStatisticsData = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_StoreFrontAdvertisementsStatisticsData) {
            return;
        }
        self::$jci_StoreFrontAdvertisementsStatisticsData = true;
        self::$instance = (new \org\allbinary\business\context\modules\storefront\statistics\advertisements\StoreFrontAdvertisementsStatisticsData())->jinit_StoreFrontAdvertisementsStatisticsData_0();
    }

    public function initFields_StoreFrontAdvertisementsStatisticsData() {
        $this->NAME = 'STOREFRONT_ADVERTISEMENTS_STATISTICS_NAME';
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_StoreFrontAdvertisementsStatisticsData_0() {
        $this->jinit_Object_0();
        $this->initFields_StoreFrontAdvertisementsStatisticsData();
        return $this;
    }
}

\org\allbinary\business\context\modules\storefront\statistics\advertisements\StoreFrontAdvertisementsStatisticsData::jclinit();

