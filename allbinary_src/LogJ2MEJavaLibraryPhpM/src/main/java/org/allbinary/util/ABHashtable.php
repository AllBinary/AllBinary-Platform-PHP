<?php
// Generated Code Do Not Modify
namespace org\allbinary\util;

class ABHashtable extends \java\util\Hashtable {
    public static $jci_ABHashtable = false;

    public static function jclinit() {
        if (self::$jci_ABHashtable) {
            return;
        }
        self::$jci_ABHashtable = true;
    }

    public function initFields_ABHashtable() {
        return $this;
    }
    public function jinit_ABHashtable_1($initialCapacity) {
        $this->jinit_Hashtable_1($initialCapacity);
        $this->initFields_ABHashtable();
        return $this;
    }
    public function jinit_ABHashtable_0() {
        $this->jinit_Hashtable_0();
        $this->initFields_ABHashtable();
        return $this;
    }
}

\org\allbinary\util\ABHashtable::jclinit();

