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
    public function jinit_ABHashtable_0() {
        $this->jinit_Hashtable_0();
        $this->initFields_ABHashtable();
        return $this;
    }
    public function size_0() {
        return parent::size_0();
    }
    public function isEmpty_0() {
        return parent::isEmpty_0();
    }
    public function elements_0() {
        return parent::elements_0();
    }
    public function contains_1($value) {
        return parent::contains_1($value);
    }
    public function containsValue_1($value) {
        return parent::containsValue_1($value);
    }
    public function containsKey_1($key) {
        return parent::containsKey_1($key);
    }
    public function get_1($key) {
        return parent::get_1($key);
    }
    public function clear_0() {
        parent::clear_0();
    }
    public function clone_0() {
        return parent::clone_0();
    }
    public function toString_0() {
        return parent::toString_0();
    }
    public function equals_1($obj) {
        return parent::equals_1($obj);
    }
    public function hashCode_0() {
        return parent::hashCode_0();
    }
}

\org\allbinary\util\ABHashtable::jclinit();

