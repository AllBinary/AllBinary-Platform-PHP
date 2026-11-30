<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class XmlOptionItemsRequestHelperFactory extends \java\lang\Object_ implements \admin\taghelpers\TagHelperFactoryInterface {
    public static $jci_XmlOptionItemsRequestHelperFactory = false;
    public static $CLASSNAME = 'admin.taghelpers.XmlOptionItemsRequestHelper';
    public static $FACTORYNAME = 'XmlOptionHelperFactory';

    public static function jclinit() {
        if (self::$jci_XmlOptionItemsRequestHelperFactory) {
            return;
        }
        self::$jci_XmlOptionItemsRequestHelperFactory = true;
    }

    public function initFields_XmlOptionItemsRequestHelperFactory() {
        return $this;
    }
    public function jinit_XmlOptionItemsRequestHelperFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_XmlOptionItemsRequestHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        return \admin\taghelpers\HelperFactory::getInstance_4(self::$FACTORYNAME, self::$CLASSNAME, $hashMap, $pageContext);
    }
}

\admin\taghelpers\XmlOptionItemsRequestHelperFactory::jclinit();

