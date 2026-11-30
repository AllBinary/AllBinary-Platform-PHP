<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class CategoryRequestHelperFactory extends \java\lang\Object_ implements \admin\taghelpers\TagHelperFactoryInterface {
    public static $jci_CategoryRequestHelperFactory = false;
    public static $CLASSNAME = 'admin.taghelpers.CategoryRequestHelper';
    public static $FACTORYNAME = 'CategoryRequestHelperFactory';

    public static function jclinit() {
        if (self::$jci_CategoryRequestHelperFactory) {
            return;
        }
        self::$jci_CategoryRequestHelperFactory = true;
    }

    public function initFields_CategoryRequestHelperFactory() {
        return $this;
    }
    public function jinit_CategoryRequestHelperFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_CategoryRequestHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        return \admin\taghelpers\HelperFactory::getInstance_4(self::$FACTORYNAME, self::$CLASSNAME, $hashMap, $pageContext);
    }
}

\admin\taghelpers\CategoryRequestHelperFactory::jclinit();

