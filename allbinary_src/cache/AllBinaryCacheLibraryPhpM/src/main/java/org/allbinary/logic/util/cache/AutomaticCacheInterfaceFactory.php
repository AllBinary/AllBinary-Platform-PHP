<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\util\cache;

class AutomaticCacheInterfaceFactory extends \java\lang\Object_ {
    public static $jci_AutomaticCacheInterfaceFactory = false;

    public static function jclinit() {
        if (self::$jci_AutomaticCacheInterfaceFactory) {
            return;
        }
        self::$jci_AutomaticCacheInterfaceFactory = true;
    }

    public function initFields_AutomaticCacheInterfaceFactory() {
        return $this;
    }
    public function jinit_AutomaticCacheInterfaceFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_AutomaticCacheInterfaceFactory();
        return $this;
    }
    public static function getInstance_3($cacheableInterfaceFactoryInterface, $cacheType, $cachePolicy) {
        throw \JR::t((new \java\lang\Exception())->jinit_Exception_1(('No such ' . \JR::s($cacheType->toString_0()))));
    }
}

\org\allbinary\logic\util\cache\AutomaticCacheInterfaceFactory::jclinit();

