<?php
// Generated Code Do Not Modify
namespace taghelpers;

class StoreTagWorkFlowHelperFactory extends \java\lang\Object_ implements \admin\taghelpers\TagHelperFactoryInterface {
    public static $jci_StoreTagWorkFlowHelperFactory = false;
    public static $CLASSNAME = 'taghelpers.StoreTagWorkFlowHelper';
    public static $FACTORYNAME = 'taghelpers.StoreTagWorkFlowHelperFactory';

    public static function jclinit() {
        if (self::$jci_StoreTagWorkFlowHelperFactory) {
            return;
        }
        self::$jci_StoreTagWorkFlowHelperFactory = true;
    }

    public function initFields_StoreTagWorkFlowHelperFactory() {
        return $this;
    }
    public function jinit_StoreTagWorkFlowHelperFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_StoreTagWorkFlowHelperFactory();
        return $this;
    }
    public function getInstance_2($propertiesHashMap, $pageContext) {
        return \admin\taghelpers\HelperFactory::getInstance_4(self::$FACTORYNAME, self::$CLASSNAME, $propertiesHashMap, $pageContext);
    }
}

\taghelpers\StoreTagWorkFlowHelperFactory::jclinit();

