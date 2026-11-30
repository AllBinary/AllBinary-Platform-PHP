<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class XmlOptionItemsHelperFactory extends \java\lang\Object_ implements \admin\taghelpers\TagHelperFactoryInterface {
    public static $jci_XmlOptionItemsHelperFactory = false;
    public static $CLASSNAME = 'admin.taghelpers.XmlOptionItemsHelper';
    public static $FACTORYNAME = 'XmlOptionHelperFactory';

    public static function jclinit() {
        if (self::$jci_XmlOptionItemsHelperFactory) {
            return;
        }
        self::$jci_XmlOptionItemsHelperFactory = true;
    }

    public function initFields_XmlOptionItemsHelperFactory() {
        return $this;
    }
    public function jinit_XmlOptionItemsHelperFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_XmlOptionItemsHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        return \admin\taghelpers\HelperFactory::getInstance_4(self::$FACTORYNAME, self::$CLASSNAME, $hashMap, $pageContext);
    }
}

\admin\taghelpers\XmlOptionItemsHelperFactory::jclinit();

