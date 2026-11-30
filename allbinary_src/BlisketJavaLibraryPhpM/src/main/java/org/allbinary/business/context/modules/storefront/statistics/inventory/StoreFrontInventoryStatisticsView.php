<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\context\modules\storefront\statistics\inventory;

class StoreFrontInventoryStatisticsView extends \java\lang\Object_ implements \org\allbinary\data\tree\dom\DomNodeInterface {
    public $storeFrontInventoryStatisticsInterface = null;
    public static $jci_StoreFrontInventoryStatisticsView = false;

    public static function jclinit() {
        if (self::$jci_StoreFrontInventoryStatisticsView) {
            return;
        }
        self::$jci_StoreFrontInventoryStatisticsView = true;
    }

    public function initFields_StoreFrontInventoryStatisticsView() {
        return $this;
    }
    public function jinit_StoreFrontInventoryStatisticsView_1($storeFrontInventoryStatisticsInterface) {
        $this->jinit_Object_0();
        $this->initFields_StoreFrontInventoryStatisticsView();
        $this->storeFrontInventoryStatisticsInterface = $storeFrontInventoryStatisticsInterface;
        return $this;
    }
    public function toXmlNode_1($document) {
        $hashMap = $this->storeFrontInventoryStatisticsInterface->toHashMap_0();
        $node = \org\allbinary\data\tree\dom\ModDomHelper::createNameValueNodes_3($document, \org\allbinary\business\context\modules\storefront\statistics\inventory\StoreFrontInventoryStatisticsData::getInstance_0()->NAME, $hashMap);
        return $node;
    }
}

\org\allbinary\business\context\modules\storefront\statistics\inventory\StoreFrontInventoryStatisticsView::jclinit();

