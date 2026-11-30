<?php
// Generated Code Do Not Modify
namespace taghelpers;

class ValidatedViewHelperFactory extends \java\lang\Object_ implements \admin\taghelpers\TagHelperFactoryInterface {
    public static $jci_ValidatedViewHelperFactory = false;
    public static $CLASSNAME = 'taghelpers.ValidationViewHelper';
    public static $FACTORYNAME = 'taghelpers.ValidationViewHelperFactory';

    public static function jclinit() {
        if (self::$jci_ValidatedViewHelperFactory) {
            return;
        }
        self::$jci_ValidatedViewHelperFactory = true;
    }

    public function initFields_ValidatedViewHelperFactory() {
        return $this;
    }
    public function jinit_ValidatedViewHelperFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_ValidatedViewHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        return \admin\taghelpers\HelperFactory::getInstance_4(self::$FACTORYNAME, self::$CLASSNAME, $hashMap, $pageContext);
    }
}

\taghelpers\ValidatedViewHelperFactory::jclinit();

