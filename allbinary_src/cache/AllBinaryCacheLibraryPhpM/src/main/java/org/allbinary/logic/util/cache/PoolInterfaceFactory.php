<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\util\cache;

class PoolInterfaceFactory extends \java\lang\Object_ {
    public static $jci_PoolInterfaceFactory = false;

    public static function jclinit() {
        if (self::$jci_PoolInterfaceFactory) {
            return;
        }
        self::$jci_PoolInterfaceFactory = true;
    }

    public function initFields_PoolInterfaceFactory() {
        return $this;
    }
    public function jinit_PoolInterfaceFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_PoolInterfaceFactory();
        return $this;
    }
    public static function getInstance_3($cacheableInterfaceFactoryInterface, $poolType, $cachePolicy) {
        throw \JR::t((new \java\lang\Exception())->jinit_Exception_1(('No Such PoolType: ' . \JR::s($poolType->toString_0()))));
    }
}

\org\allbinary\logic\util\cache\PoolInterfaceFactory::jclinit();

