<?php
// Generated Code Do Not Modify
namespace taghelpers\transform\info;

class TransformInfoRequestHelperFactory extends \java\lang\Object_ implements \admin\taghelpers\TagHelperFactoryInterface {
    public static $jci_TransformInfoRequestHelperFactory = false;
    public static $CLASSNAME = 'taghelpers.transform.info.TransformInfoRequestHelper';
    public static $FACTORYNAME = 'TransformInfoRequestHelperFactory';

    public static function jclinit() {
        if (self::$jci_TransformInfoRequestHelperFactory) {
            return;
        }
        self::$jci_TransformInfoRequestHelperFactory = true;
    }

    public function initFields_TransformInfoRequestHelperFactory() {
        return $this;
    }
    public function jinit_TransformInfoRequestHelperFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_TransformInfoRequestHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        return \admin\taghelpers\HelperFactory::getInstance_4(self::$FACTORYNAME, self::$CLASSNAME, $hashMap, $pageContext);
    }
}

\taghelpers\transform\info\TransformInfoRequestHelperFactory::jclinit();

