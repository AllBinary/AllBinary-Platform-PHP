<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class AdminConfigurationHelperFactory extends \java\lang\Object_ implements \admin\taghelpers\TagHelperFactoryInterface {
    public static $jci_AdminConfigurationHelperFactory = false;
    public static $CLASSNAME = 'admin.taghelpers.AdminConfigurationHelper';
    public static $FACTORYNAME = 'AdminConfigurationHelperFactory';

    public static function jclinit() {
        if (self::$jci_AdminConfigurationHelperFactory) {
            return;
        }
        self::$jci_AdminConfigurationHelperFactory = true;
    }

    public function initFields_AdminConfigurationHelperFactory() {
        return $this;
    }
    public function jinit_AdminConfigurationHelperFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_AdminConfigurationHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        return \admin\taghelpers\HelperFactory::getInstance_4(self::$FACTORYNAME, self::$CLASSNAME, $hashMap, $pageContext);
    }
}

\admin\taghelpers\AdminConfigurationHelperFactory::jclinit();

