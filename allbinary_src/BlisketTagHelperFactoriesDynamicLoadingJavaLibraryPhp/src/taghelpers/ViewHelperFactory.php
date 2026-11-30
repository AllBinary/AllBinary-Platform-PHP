<?php
// Generated Code Do Not Modify
namespace taghelpers;

class ViewHelperFactory extends \java\lang\Object_ implements \admin\taghelpers\TagHelperFactoryInterface {
    public static $jci_ViewHelperFactory = false;
    public static $CLASSNAME = 'taghelpers.ViewHelper';
    public static $FACTORYNAME = 'taghelpers.ViewHelperFactory';

    public static function jclinit() {
        if (self::$jci_ViewHelperFactory) {
            return;
        }
        self::$jci_ViewHelperFactory = true;
    }

    public function initFields_ViewHelperFactory() {
        return $this;
    }
    public function jinit_ViewHelperFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_ViewHelperFactory();
        return $this;
    }
    public function getInstance_2($propertiesHashMap, $pageContext) {
        return \admin\taghelpers\HelperFactory::getInstance_4(self::$FACTORYNAME, self::$CLASSNAME, $propertiesHashMap, $pageContext);
    }
}

\taghelpers\ViewHelperFactory::jclinit();

