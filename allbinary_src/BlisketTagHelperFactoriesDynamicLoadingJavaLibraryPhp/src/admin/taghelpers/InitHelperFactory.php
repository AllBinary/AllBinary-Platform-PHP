<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class InitHelperFactory extends \java\lang\Object_ implements \admin\taghelpers\TagHelperFactoryInterface {
    public static $jci_InitHelperFactory = false;
    public static $CLASSNAME = 'admin.taghelpers.InitHelper';
    public static $FACTORYNAME = 'InitHelperFactory';

    public static function jclinit() {
        if (self::$jci_InitHelperFactory) {
            return;
        }
        self::$jci_InitHelperFactory = true;
    }

    public function initFields_InitHelperFactory() {
        return $this;
    }
    public function jinit_InitHelperFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_InitHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        return \admin\taghelpers\HelperFactory::getInstance_4(self::$FACTORYNAME, self::$CLASSNAME, $hashMap, $pageContext);
    }
}

\admin\taghelpers\InitHelperFactory::jclinit();

