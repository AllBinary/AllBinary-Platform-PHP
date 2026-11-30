<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\context\modules\storefront\statistics\advertisements;

class StoreFrontAdvertisementsStatistics extends \java\lang\Object_ implements \org\allbinary\business\context\modules\storefront\statistics\advertisements\StoreFrontAdvertisementsStatisticsInterface {
    public static $jci_StoreFrontAdvertisementsStatistics = false;

    public static function jclinit() {
        if (self::$jci_StoreFrontAdvertisementsStatistics) {
            return;
        }
        self::$jci_StoreFrontAdvertisementsStatistics = true;
    }

    public function initFields_StoreFrontAdvertisementsStatistics() {
        return $this;
    }
    public function jinit_StoreFrontAdvertisementsStatistics_1($storeFrontInterface) {
        $this->jinit_Object_0();
        $this->initFields_StoreFrontAdvertisementsStatistics();
        return $this;
    }
    public function toHashMap_0() {
        $hashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        return $hashMap;
    }
    public function toVector_0() {
        return null;
    }
    public function getKey_0() {
        return null;
    }
}

\org\allbinary\business\context\modules\storefront\statistics\advertisements\StoreFrontAdvertisementsStatistics::jclinit();

