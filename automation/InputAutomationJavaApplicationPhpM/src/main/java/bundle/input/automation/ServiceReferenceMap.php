<?php
// Generated Code Do Not Modify
namespace bundle\input\automation;

class ServiceReferenceMap extends \java\lang\Object_ implements \java\util\Map {
    public $serviceReference = null;
    public static $jci_ServiceReferenceMap = false;

    public static function jclinit() {
        if (self::$jci_ServiceReferenceMap) {
            return;
        }
        self::$jci_ServiceReferenceMap = true;
    }

    public function initFields_ServiceReferenceMap() {
        return $this;
    }
    public function jinit_ServiceReferenceMap_1($serviceReference) {
        $this->jinit_Object_0();
        $this->initFields_ServiceReferenceMap();
        $this->serviceReference = $serviceReference;
        return $this;
    }
    public function size_0() {
        return -1;
    }
    public function isEmpty_0() {
        return false;
    }
    public function containsKey_1($key) {
        return false;
    }
    public function containsValue_1($value) {
        return false;
    }
    public function get_1($key) {
        return $this->serviceReference->getProperty_1($key);
    }
    public function put_2($key, $value) {
        return null;
    }
    public function remove_1($key) {
        return null;
    }
    public function putAll_1($m) {
    }
    public function clear_0() {
    }
    public function keySet_0() {
        $keyStringArray = $this->serviceReference->getPropertyKeys_0();
        return null;
    }
    public function values_0() {
        return null;
    }
    public function entrySet_0() {
        return null;
    }
    public static function toString_1($map) {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        return $stringBuffer->toString_0();
    }
}

\bundle\input\automation\ServiceReferenceMap::jclinit();

