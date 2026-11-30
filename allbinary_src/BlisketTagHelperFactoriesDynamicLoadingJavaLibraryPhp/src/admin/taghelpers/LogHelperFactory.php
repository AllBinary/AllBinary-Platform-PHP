<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class LogHelperFactory extends \java\lang\Object_ implements \admin\taghelpers\TagHelperFactoryInterface {
    public static $jci_LogHelperFactory = false;
    public static $CLASSNAME = 'admin.taghelpers.LogHelper';
    public static $FACTORYNAME = 'LogelperFactory';

    public static function jclinit() {
        if (self::$jci_LogHelperFactory) {
            return;
        }
        self::$jci_LogHelperFactory = true;
    }

    public function initFields_LogHelperFactory() {
        return $this;
    }
    public function jinit_LogHelperFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_LogHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        return \admin\taghelpers\HelperFactory::getInstance_4(self::$FACTORYNAME, self::$CLASSNAME, $hashMap, $pageContext);
    }
}

\admin\taghelpers\LogHelperFactory::jclinit();

