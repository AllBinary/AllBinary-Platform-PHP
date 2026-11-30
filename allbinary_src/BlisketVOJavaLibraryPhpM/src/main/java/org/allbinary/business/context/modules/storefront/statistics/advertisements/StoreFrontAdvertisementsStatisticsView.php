<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\context\modules\storefront\statistics\advertisements;

class StoreFrontAdvertisementsStatisticsView extends \java\lang\Object_ implements \org\allbinary\data\tree\dom\DomNodeInterface {
    public $storeFrontAdvertisementsStatisticsInterface = null;
    public static $jci_StoreFrontAdvertisementsStatisticsView = false;

    public static function jclinit() {
        if (self::$jci_StoreFrontAdvertisementsStatisticsView) {
            return;
        }
        self::$jci_StoreFrontAdvertisementsStatisticsView = true;
    }

    public function initFields_StoreFrontAdvertisementsStatisticsView() {
        return $this;
    }
    public function jinit_StoreFrontAdvertisementsStatisticsView_1($storeFrontAdvertisementsStatisticsInterface) {
        $this->jinit_Object_0();
        $this->initFields_StoreFrontAdvertisementsStatisticsView();
        $this->storeFrontAdvertisementsStatisticsInterface = $storeFrontAdvertisementsStatisticsInterface;
        return $this;
    }
    public function toXmlNode_1($document) {
        $hashMap = $this->storeFrontAdvertisementsStatisticsInterface->toHashMap_0();
        $node = \org\allbinary\data\tree\dom\ModDomHelper::createNameValueNodes_3($document, \org\allbinary\business\context\modules\storefront\statistics\advertisements\StoreFrontAdvertisementsStatisticsData::getInstance_0()->NAME, $hashMap);
        return $node;
    }
}

\org\allbinary\business\context\modules\storefront\statistics\advertisements\StoreFrontAdvertisementsStatisticsView::jclinit();

