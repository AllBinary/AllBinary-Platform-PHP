<?php
// Generated Code Do Not Modify
namespace org\allbinary\util;

class ABHashSet extends \java\util\HashSet {
    public static $jci_ABHashSet = false;

    public static function jclinit() {
        if (self::$jci_ABHashSet) {
            return;
        }
        self::$jci_ABHashSet = true;
    }

    public function initFields_ABHashSet() {
        return $this;
    }

    public function jinit_ABHashSet_0() {
        $this->jinit_HashSet_0();
        $this->initFields_ABHashSet();
        return $this;
    }
}

\org\allbinary\util\ABHashSet::jclinit();

