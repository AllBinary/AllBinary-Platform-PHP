<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class CustomLoaderHelperFactory extends \java\lang\Object_ implements \admin\taghelpers\TagHelperFactoryInterface {
    public static $jci_CustomLoaderHelperFactory = false;
    public static $CLASSNAME = 'admin.taghelpers.CustomLoaderHelper';
    public static $FACTORYNAME = 'CustomLoaderHelperFactory';

    public static function jclinit() {
        if (self::$jci_CustomLoaderHelperFactory) {
            return;
        }
        self::$jci_CustomLoaderHelperFactory = true;
    }

    public function initFields_CustomLoaderHelperFactory() {
        return $this;
    }
    public function jinit_CustomLoaderHelperFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_CustomLoaderHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        $abeClientInformation = \org\allbinary\logic\system\security\licensing\ServiceClientInformationInterfaceFactory::getInstance_0();
        return \admin\taghelpers\HelperFactory::getInstance_5($abeClientInformation, self::$FACTORYNAME, self::$CLASSNAME, $hashMap, $pageContext);
    }
    public function getInstance_1($abeClientInformation) {
        return \admin\taghelpers\HelperFactory::getInstance_3($abeClientInformation, self::$FACTORYNAME, self::$CLASSNAME);
    }
}

\admin\taghelpers\CustomLoaderHelperFactory::jclinit();

