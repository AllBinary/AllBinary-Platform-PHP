<?php
// Generated Code Do Not Modify
namespace taghelpers\transform\info;

class TransformInfoHelperFactory extends \java\lang\Object_ implements \admin\taghelpers\TagHelperFactoryInterface {
    public static $jci_TransformInfoHelperFactory = false;
    public static $CLASSNAME = 'taghelpers.transform.info.TransformInfoHelper';
    public static $FACTORYNAME = 'TransformInfoHelperFactory';

    public static function jclinit() {
        if (self::$jci_TransformInfoHelperFactory) {
            return;
        }
        self::$jci_TransformInfoHelperFactory = true;
    }

    public function initFields_TransformInfoHelperFactory() {
        return $this;
    }
    public function jinit_TransformInfoHelperFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_TransformInfoHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        return \admin\taghelpers\HelperFactory::getInstance_4(self::$FACTORYNAME, self::$CLASSNAME, $hashMap, $pageContext);
    }
}

\taghelpers\transform\info\TransformInfoHelperFactory::jclinit();

