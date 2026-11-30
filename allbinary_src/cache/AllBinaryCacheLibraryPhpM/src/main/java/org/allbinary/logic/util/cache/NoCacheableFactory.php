<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\util\cache;

class NoCacheableFactory extends \java\lang\Object_ implements \org\allbinary\logic\util\cache\CacheableInterfaceFactoryInterface {
    public static $jci_NoCacheableFactory = false;

    public static function jclinit() {
        if (self::$jci_NoCacheableFactory) {
            return;
        }
        self::$jci_NoCacheableFactory = true;
    }

    public function initFields_NoCacheableFactory() {
        return $this;
    }
    public function jinit_NoCacheableFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_NoCacheableFactory();
        return $this;
    }
    public function getInstance_1($key) {
        throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('This Factory Does Not'));
    }
}

\org\allbinary\logic\util\cache\NoCacheableFactory::jclinit();

