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
    public function size_0() {
        return parent::size_0();
    }
    public function isEmpty_0() {
        return parent::isEmpty_0();
    }
    public function get_1($key) {
        return parent::get_1($key);
    }
    public function containsKey_1($key) {
        return parent::containsKey_1($key);
    }
    public function put_2($key, $value) {
        return parent::put_2($key, $value);
    }
    public function putAll_1($map) {
        parent::putAll_1($map);
    }
    public function remove_1($key) {
        return parent::remove_1($key);
    }
    public function clear_0() {
        parent::clear_0();
    }
    public function containsValue_1($value) {
        return parent::containsValue_1($value);
    }
    public function keySet_0() {
        return parent::keySet_0();
    }
    public function entrySet_0() {
        return parent::entrySet_0();
    }
    public function getOrDefault_2($key, $defaultValue) {
        return parent::getOrDefault_2($key, $defaultValue);
    }
    public function putIfAbsent_2($key, $value) {
        return parent::putIfAbsent_2($key, $value);
    }
    public function clone_0() {
        return parent::clone_0();
    }
}

\org\allbinary\util\ABHashMap::jclinit();

