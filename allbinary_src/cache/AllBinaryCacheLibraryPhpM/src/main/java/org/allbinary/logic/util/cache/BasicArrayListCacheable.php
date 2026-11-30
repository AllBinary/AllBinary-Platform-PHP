<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\util\cache;

class BasicArrayListCacheable extends \org\allbinary\util\BasicArrayListD implements \org\allbinary\logic\util\cache\CacheableInterface {
    public static $jci_BasicArrayListCacheable = false;

    public static function jclinit() {
        if (self::$jci_BasicArrayListCacheable) {
            return;
        }
        self::$jci_BasicArrayListCacheable = true;
    }

    public function initFields_BasicArrayListCacheable() {
        return $this;
    }

    public function jinit_BasicArrayListCacheable_0() {
        $this->jinit_BasicArrayListD_0();
        $this->initFields_BasicArrayListCacheable();
        return $this;
    }
    public function getKey_0() {
        return \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
    }
}

\org\allbinary\logic\util\cache\BasicArrayListCacheable::jclinit();

