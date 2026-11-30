<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class BasicGroupItemsRequestHelperFactory extends \java\lang\Object_ implements \admin\taghelpers\TagHelperFactoryInterface {
    public static $jci_BasicGroupItemsRequestHelperFactory = false;
    public static $CLASSNAME = 'admin.taghelpers.BasicGroupItemsRequestHelper';
    public static $FACTORYNAME = 'BasicGroupItemsRequestHelperFactory';

    public static function jclinit() {
        if (self::$jci_BasicGroupItemsRequestHelperFactory) {
            return;
        }
        self::$jci_BasicGroupItemsRequestHelperFactory = true;
    }

    public function initFields_BasicGroupItemsRequestHelperFactory() {
        return $this;
    }
    public function jinit_BasicGroupItemsRequestHelperFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_BasicGroupItemsRequestHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        return \admin\taghelpers\HelperFactory::getInstance_4(self::$FACTORYNAME, self::$CLASSNAME, $hashMap, $pageContext);
    }
}

\admin\taghelpers\BasicGroupItemsRequestHelperFactory::jclinit();

