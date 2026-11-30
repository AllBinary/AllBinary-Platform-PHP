<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class StaticPagesRequestHelperFactory extends \java\lang\Object_ implements \admin\taghelpers\TagHelperFactoryInterface {
    public static $jci_StaticPagesRequestHelperFactory = false;
    public static $CLASSNAME = 'admin.taghelpers.StaticPagesRequestHelper';
    public static $FACTORYNAME = 'StaticPagesRequestHelperFactory';

    public static function jclinit() {
        if (self::$jci_StaticPagesRequestHelperFactory) {
            return;
        }
        self::$jci_StaticPagesRequestHelperFactory = true;
    }

    public function initFields_StaticPagesRequestHelperFactory() {
        return $this;
    }
    public function jinit_StaticPagesRequestHelperFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_StaticPagesRequestHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        return \admin\taghelpers\HelperFactory::getInstance_4(self::$FACTORYNAME, self::$CLASSNAME, $hashMap, $pageContext);
    }
}

\admin\taghelpers\StaticPagesRequestHelperFactory::jclinit();

