<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\java\vm\stats;

class JvmStatisticsView extends \org\allbinary\logic\communication\java\vm\stats\JvmStatisticsMapping implements \org\allbinary\data\tree\dom\DomNodeInterface {
    public static $jci_JvmStatisticsView = false;

    public static function jclinit() {
        if (self::$jci_JvmStatisticsView) {
            return;
        }
        self::$jci_JvmStatisticsView = true;
    }

    public function initFields_JvmStatisticsView() {
        return $this;
    }
    public function jinit_JvmStatisticsView_0() {
        $this->jinit_JvmStatisticsMapping_0();
        $this->initFields_JvmStatisticsView();
        return $this;
    }
    public function toXmlNode_1($document) {
        $hashMap = $this->toHashMap_0();
        $node = \org\allbinary\data\tree\dom\ModDomHelper::createNameValueNodes_3($document, \org\allbinary\logic\communication\java\vm\stats\JvmStatisticsData::$NAME, $hashMap);
        return $node;
    }
}

\org\allbinary\logic\communication\java\vm\stats\JvmStatisticsView::jclinit();

