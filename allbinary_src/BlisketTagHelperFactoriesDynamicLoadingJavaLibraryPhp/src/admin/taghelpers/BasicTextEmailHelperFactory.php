<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class BasicTextEmailHelperFactory extends \java\lang\Object_ implements \admin\taghelpers\TagHelperFactoryInterface {
    public static $jci_BasicTextEmailHelperFactory = false;
    public static $CLASSNAME = 'admin.taghelpers.BasicTextEmailHelper';
    public static $FACTORYNAME = 'BasicTextEmailHelperFactory';

    public static function jclinit() {
        if (self::$jci_BasicTextEmailHelperFactory) {
            return;
        }
        self::$jci_BasicTextEmailHelperFactory = true;
    }

    public function initFields_BasicTextEmailHelperFactory() {
        return $this;
    }
    public function jinit_BasicTextEmailHelperFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_BasicTextEmailHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        return \admin\taghelpers\HelperFactory::getInstance_4(self::$FACTORYNAME, self::$CLASSNAME, $hashMap, $pageContext);
    }
}

\admin\taghelpers\BasicTextEmailHelperFactory::jclinit();

