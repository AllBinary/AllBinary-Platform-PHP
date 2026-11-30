<?php
// Generated Code Do Not Modify
namespace org\allbinary\util;

class ABHashMap extends \java\util\HashMap {
    public static $jci_ABHashMap = false;

    public static function jclinit() {
        if (self::$jci_ABHashMap) {
            return;
        }
        self::$jci_ABHashMap = true;
    }

    public function initFields_ABHashMap() {
        return $this;
    }

    public function jinit_ABHashMap_0() {
        $this->jinit_HashMap_0();
        $this->initFields_ABHashMap();
        return $this;
    }
}

\org\allbinary\util\ABHashMap::jclinit();

