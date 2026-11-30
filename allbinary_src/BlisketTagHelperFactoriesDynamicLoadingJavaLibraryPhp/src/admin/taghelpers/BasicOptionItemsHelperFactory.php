<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class BasicOptionItemsHelperFactory extends \java\lang\Object_ implements \admin\taghelpers\TagHelperFactoryInterface {
    public static $jci_BasicOptionItemsHelperFactory = false;
    public static $CLASSNAME = 'admin.taghelpers.BasicOptionItemsHelper';
    public static $FACTORYNAME = 'BasicOptionItemsHelperFactory';

    public static function jclinit() {
        if (self::$jci_BasicOptionItemsHelperFactory) {
            return;
        }
        self::$jci_BasicOptionItemsHelperFactory = true;
    }

    public function initFields_BasicOptionItemsHelperFactory() {
        return $this;
    }
    public function jinit_BasicOptionItemsHelperFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_BasicOptionItemsHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        return \admin\taghelpers\HelperFactory::getInstance_4(self::$FACTORYNAME, self::$CLASSNAME, $hashMap, $pageContext);
    }
}

\admin\taghelpers\BasicOptionItemsHelperFactory::jclinit();

