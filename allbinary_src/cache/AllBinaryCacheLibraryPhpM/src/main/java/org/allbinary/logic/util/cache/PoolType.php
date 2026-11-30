<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\util\cache;

class PoolType extends \java\lang\Object_ {
    public $cacheType = null;
    public static $jci_PoolType = false;

    public static function jclinit() {
        if (self::$jci_PoolType) {
            return;
        }
        self::$jci_PoolType = true;
    }

    public function initFields_PoolType() {
        return $this;
    }
    public function jinit_PoolType_1($cacheType) {
        $this->jinit_Object_0();
        $this->initFields_PoolType();
        $this->cacheType = $cacheType;
        return $this;
    }
    public function getCacheType_0() {
        return $this->cacheType;
    }
    public function toString_0() {
        $POOL_TYPE = 'PoolType: ';
        return (\JR::s($POOL_TYPE) . \JR::s($this->getCacheType_0()->toString_0()));
    }
}

\org\allbinary\logic\util\cache\PoolType::jclinit();

