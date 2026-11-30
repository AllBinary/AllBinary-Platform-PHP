<?php
// Generated Code Do Not Modify
namespace org\allbinary\thirdparty\store;

class ThirdPartyStoreFactory extends \java\lang\Object_ {
    public static $jci_ThirdPartyStoreFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ThirdPartyStoreFactory) {
            return;
        }
        self::$jci_ThirdPartyStoreFactory = true;
        self::$instance = (new \org\allbinary\thirdparty\store\NoThirdPartyStore())->jinit_NoThirdPartyStore_0();
    }

    public function initFields_ThirdPartyStoreFactory() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_ThirdPartyStoreFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_ThirdPartyStoreFactory();
        return $this;
    }
}

\org\allbinary\thirdparty\store\ThirdPartyStoreFactory::jclinit();

