<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class BasicOptionItemsRequestHelperFactory extends \java\lang\Object_ implements \admin\taghelpers\TagHelperFactoryInterface {
    public static $jci_BasicOptionItemsRequestHelperFactory = false;
    public static $CLASSNAME = 'admin.taghelpers.BasicOptionItemsRequestHelper';
    public static $FACTORYNAME = 'BasicOptionItemsRequestHelperFactory';

    public static function jclinit() {
        if (self::$jci_BasicOptionItemsRequestHelperFactory) {
            return;
        }
        self::$jci_BasicOptionItemsRequestHelperFactory = true;
    }

    public function initFields_BasicOptionItemsRequestHelperFactory() {
        return $this;
    }
    public function jinit_BasicOptionItemsRequestHelperFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_BasicOptionItemsRequestHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        return \admin\taghelpers\HelperFactory::getInstance_4(self::$FACTORYNAME, self::$CLASSNAME, $hashMap, $pageContext);
    }
}

\admin\taghelpers\BasicOptionItemsRequestHelperFactory::jclinit();

