<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class QuoteRequestHelperFactory extends \java\lang\Object_ implements \admin\taghelpers\TagHelperFactoryInterface {
    public static $jci_QuoteRequestHelperFactory = false;
    public static $CLASSNAME = 'admin.taghelpers.QuoteRequestHelper';
    public static $FACTORYNAME = 'QuodeRequestHelperFactory';

    public static function jclinit() {
        if (self::$jci_QuoteRequestHelperFactory) {
            return;
        }
        self::$jci_QuoteRequestHelperFactory = true;
    }

    public function initFields_QuoteRequestHelperFactory() {
        return $this;
    }
    public function jinit_QuoteRequestHelperFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_QuoteRequestHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        return \admin\taghelpers\HelperFactory::getInstance_4(self::$FACTORYNAME, self::$CLASSNAME, $hashMap, $pageContext);
    }
}

\admin\taghelpers\QuoteRequestHelperFactory::jclinit();

