<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class UserHelperFactory extends \java\lang\Object_ implements \admin\taghelpers\TagHelperFactoryInterface {
    public static $jci_UserHelperFactory = false;
    public static $CLASSNAME = 'admin.taghelpers.UserHelper';
    public static $FACTORYNAME = 'UserHelperFactory';

    public static function jclinit() {
        if (self::$jci_UserHelperFactory) {
            return;
        }
        self::$jci_UserHelperFactory = true;
    }

    public function initFields_UserHelperFactory() {
        return $this;
    }
    public function jinit_UserHelperFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_UserHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        return \admin\taghelpers\HelperFactory::getInstance_4(self::$FACTORYNAME, self::$CLASSNAME, $hashMap, $pageContext);
    }
}

\admin\taghelpers\UserHelperFactory::jclinit();

