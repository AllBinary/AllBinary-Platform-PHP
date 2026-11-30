<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\util\cache;

class CacheType extends \java\lang\Object_ {
    public $vendor = null;
    public $type = null;
    public static $jci_CacheType = false;

    public static function jclinit() {
        if (self::$jci_CacheType) {
            return;
        }
        self::$jci_CacheType = true;
    }

    public function initFields_CacheType() {
        return $this;
    }
    public function jinit_CacheType_2($vendor, $type) {
        $this->jinit_Object_0();
        $this->initFields_CacheType();
        $this->vendor = $vendor;
        $this->type = $type;
        return $this;
    }
    public function getVendor_0() {
        return $this->vendor;
    }
    public function getType_0() {
        return $this->type;
    }
    public function toString_0() {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1('CacheType: Vendor: ');
        $stringBuffer->append_1($this->getVendor_0());
        $stringBuffer->append_1(' Type: ');
        $stringBuffer->append_1($this->getType_0());
        return $stringBuffer->toString_0();
    }
}

\org\allbinary\logic\util\cache\CacheType::jclinit();

