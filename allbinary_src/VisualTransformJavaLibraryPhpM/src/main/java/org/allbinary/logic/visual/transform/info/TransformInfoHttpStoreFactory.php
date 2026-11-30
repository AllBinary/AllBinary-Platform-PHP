<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\transform\info;

class TransformInfoHttpStoreFactory extends \java\lang\Object_ implements \org\allbinary\logic\visual\transform\info\TransformInfoFactoryInterface {
    public static $jci_TransformInfoHttpStoreFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_TransformInfoHttpStoreFactory) {
            return;
        }
        self::$jci_TransformInfoHttpStoreFactory = true;
        self::$instance = (new \org\allbinary\logic\visual\transform\info\TransformInfoHttpStoreFactory())->jinit_TransformInfoHttpStoreFactory_0();
    }

    public function initFields_TransformInfoHttpStoreFactory() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_TransformInfoHttpStoreFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_TransformInfoHttpStoreFactory();
        return $this;
    }
    public function getInstance_3($databaseHashMap, $propertiesHashMap, $pageContext) {
        return (new \org\allbinary\logic\visual\transform\info\TransformInfoHttpStore())->jinit_TransformInfoHttpStore_3($databaseHashMap, $propertiesHashMap, $pageContext);
    }
}

\org\allbinary\logic\visual\transform\info\TransformInfoHttpStoreFactory::jclinit();

