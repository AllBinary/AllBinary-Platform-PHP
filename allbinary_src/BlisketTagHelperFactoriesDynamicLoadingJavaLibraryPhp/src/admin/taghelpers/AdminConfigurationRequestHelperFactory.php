<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class AdminConfigurationRequestHelperFactory extends \java\lang\Object_ implements \admin\taghelpers\TagHelperFactoryInterface {
    public static $jci_AdminConfigurationRequestHelperFactory = false;
    public static $CLASSNAME = 'admin.taghelpers.AdminConfigurationRequestHelper';
    public static $FACTORYNAME = 'AdminConfigurationRequestHelperFactory';

    public static function jclinit() {
        if (self::$jci_AdminConfigurationRequestHelperFactory) {
            return;
        }
        self::$jci_AdminConfigurationRequestHelperFactory = true;
    }

    public function initFields_AdminConfigurationRequestHelperFactory() {
        return $this;
    }
    public function jinit_AdminConfigurationRequestHelperFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_AdminConfigurationRequestHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        return \admin\taghelpers\HelperFactory::getInstance_4(self::$FACTORYNAME, self::$CLASSNAME, $hashMap, $pageContext);
    }
}

\admin\taghelpers\AdminConfigurationRequestHelperFactory::jclinit();

