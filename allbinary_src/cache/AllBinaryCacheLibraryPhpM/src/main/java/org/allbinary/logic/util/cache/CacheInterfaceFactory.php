<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\util\cache;

class CacheInterfaceFactory extends \java\lang\Object_ {
    public static $jci_CacheInterfaceFactory = false;

    public static function jclinit() {
        if (self::$jci_CacheInterfaceFactory) {
            return;
        }
        self::$jci_CacheInterfaceFactory = true;
    }

    public function initFields_CacheInterfaceFactory() {
        return $this;
    }
    public function jinit_CacheInterfaceFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_CacheInterfaceFactory();
        return $this;
    }
    public static function getInstance_2($cacheType, $cachePolicy) {
        throw \JR::t((new \java\lang\Exception())->jinit_Exception_1(('No such ' . \JR::s($cacheType->toString_0()))));
    }
}

\org\allbinary\logic\util\cache\CacheInterfaceFactory::jclinit();

