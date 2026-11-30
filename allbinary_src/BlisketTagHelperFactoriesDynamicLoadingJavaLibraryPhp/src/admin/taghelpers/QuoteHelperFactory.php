<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class QuoteHelperFactory extends \java\lang\Object_ implements \admin\taghelpers\TagHelperFactoryInterface {
    public static $jci_QuoteHelperFactory = false;
    public static $CLASSNAME = 'admin.taghelpers.QuoteHelper';
    public static $FACTORYNAME = 'QuoteHelperFactory';

    public static function jclinit() {
        if (self::$jci_QuoteHelperFactory) {
            return;
        }
        self::$jci_QuoteHelperFactory = true;
    }

    public function initFields_QuoteHelperFactory() {
        return $this;
    }
    public function jinit_QuoteHelperFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_QuoteHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        return \admin\taghelpers\HelperFactory::getInstance_4(self::$FACTORYNAME, self::$CLASSNAME, $hashMap, $pageContext);
    }
}

\admin\taghelpers\QuoteHelperFactory::jclinit();

