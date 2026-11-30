<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\context\modules\storefront\statistics\orders\history;

class StoreFrontOrdersHistoryStatisticsView extends \java\lang\Object_ implements \org\allbinary\data\tree\dom\DomNodeInterface {
    public $storeFrontOrdersHistoryStatisticsInterface = null;
    public static $jci_StoreFrontOrdersHistoryStatisticsView = false;

    public static function jclinit() {
        if (self::$jci_StoreFrontOrdersHistoryStatisticsView) {
            return;
        }
        self::$jci_StoreFrontOrdersHistoryStatisticsView = true;
    }

    public function initFields_StoreFrontOrdersHistoryStatisticsView() {
        return $this;
    }
    public function jinit_StoreFrontOrdersHistoryStatisticsView_1($storeFrontOrdersHistoryStatisticsInterface) {
        $this->jinit_Object_0();
        $this->initFields_StoreFrontOrdersHistoryStatisticsView();
        $this->storeFrontOrdersHistoryStatisticsInterface = $storeFrontOrdersHistoryStatisticsInterface;
        return $this;
    }
    public function toXmlNode_1($document) {
        $hashMap = $this->storeFrontOrdersHistoryStatisticsInterface->toHashMap_0();
        $node = \org\allbinary\data\tree\dom\ModDomHelper::createNameValueNodes_3($document, \org\allbinary\business\context\modules\storefront\statistics\orders\history\StoreFrontOrdersHistoryStatisticsData::getInstance_0()->NAME, $hashMap);
        return $node;
    }
}

\org\allbinary\business\context\modules\storefront\statistics\orders\history\StoreFrontOrdersHistoryStatisticsView::jclinit();

