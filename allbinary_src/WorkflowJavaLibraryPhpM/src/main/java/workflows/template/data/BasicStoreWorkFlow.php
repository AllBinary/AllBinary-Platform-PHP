<?php
// Generated Code Do Not Modify
namespace workflows\template\data;

class BasicStoreWorkFlow extends \workflows\template\data\BasicWorkFlow implements \org\allbinary\logic\control\workflow\StoreWorkFlowInterface {
    public static $jci_BasicStoreWorkFlow = false;

    public static function jclinit() {
        if (self::$jci_BasicStoreWorkFlow) {
            return;
        }
        self::$jci_BasicStoreWorkFlow = true;
    }

    public function initFields_BasicStoreWorkFlow() {
        return $this;
    }
    public function jinit_BasicStoreWorkFlow_2($propertiesHashMap, $pageContext) {
        $this->jinit_BasicWorkFlow_2($propertiesHashMap, $pageContext);
        $this->initFields_BasicStoreWorkFlow();
        return $this;
    }
    public function getStoreName_0() {
        return $this->getPropertiesHashMap_0()->get_1(\org\allbinary\business\context\modules\storefront\StoreFrontData::getInstance_0()->NAME);
    }
}

\workflows\template\data\BasicStoreWorkFlow::jclinit();

