<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\util\cache;

class BaseBasicArrayListCache extends \java\lang\Object_ {
    public $list = null;
    public static $jci_BaseBasicArrayListCache = false;

    public static function jclinit() {
        if (self::$jci_BaseBasicArrayListCache) {
            return;
        }
        self::$jci_BaseBasicArrayListCache = true;
    }

    public function initFields_BaseBasicArrayListCache() {
        $this->list = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $this;
    }

    public function jinit_BaseBasicArrayListCache_0() {
        $this->jinit_Object_0();
        $this->initFields_BaseBasicArrayListCache();
        return $this;
    }
    public function log_0() {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1('S: ');
        $stringBuffer->appendint_1($this->list->size_0());
        return $stringBuffer->toString_0();
    }
}

\org\allbinary\logic\util\cache\BaseBasicArrayListCache::jclinit();

