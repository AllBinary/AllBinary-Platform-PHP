<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class UpdateOrderHelperFactory extends \java\lang\Object_ implements \admin\taghelpers\TagHelperFactoryInterface {
    public static $jci_UpdateOrderHelperFactory = false;
    public static $CLASSNAME = 'admin.taghelpers.UpdateOrderHelper';
    public static $FACTORYNAME = 'UpdateOrderHelperFactory';

    public static function jclinit() {
        if (self::$jci_UpdateOrderHelperFactory) {
            return;
        }
        self::$jci_UpdateOrderHelperFactory = true;
    }

    public function initFields_UpdateOrderHelperFactory() {
        return $this;
    }
    public function jinit_UpdateOrderHelperFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_UpdateOrderHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        return \admin\taghelpers\HelperFactory::getInstance_4(self::$FACTORYNAME, self::$CLASSNAME, $hashMap, $pageContext);
    }
}

\admin\taghelpers\UpdateOrderHelperFactory::jclinit();

