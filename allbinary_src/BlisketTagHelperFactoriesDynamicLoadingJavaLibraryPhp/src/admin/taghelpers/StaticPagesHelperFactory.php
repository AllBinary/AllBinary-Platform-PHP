<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class StaticPagesHelperFactory extends \java\lang\Object_ implements \admin\taghelpers\TagHelperFactoryInterface {
    public static $jci_StaticPagesHelperFactory = false;
    public static $CLASSNAME = 'admin.taghelpers.StaticPagesHelper';
    public static $FACTORYNAME = 'StaticPagesHelperFactory';

    public static function jclinit() {
        if (self::$jci_StaticPagesHelperFactory) {
            return;
        }
        self::$jci_StaticPagesHelperFactory = true;
    }

    public function initFields_StaticPagesHelperFactory() {
        return $this;
    }
    public function jinit_StaticPagesHelperFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_StaticPagesHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        return \admin\taghelpers\HelperFactory::getInstance_4(self::$FACTORYNAME, self::$CLASSNAME, $hashMap, $pageContext);
    }
}

\admin\taghelpers\StaticPagesHelperFactory::jclinit();

