<?php
// Generated Code Do Not Modify
namespace org\osgi\framework;

class NullServiceReference extends \java\lang\Object_ {
    public static $jci_NullServiceReference = false;

    public static function jclinit() {
        if (self::$jci_NullServiceReference) {
            return;
        }
        self::$jci_NullServiceReference = true;
    }

    public function initFields_NullServiceReference() {
        return $this;
    }

    public function jinit_NullServiceReference_0() {
        $this->jinit_Object_0();
        $this->initFields_NullServiceReference();
        return $this;
    }
    public function getProperty_1($key) {
        return \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT;
    }
    public function getPropertyKeys_0() {
        return \org\allbinary\logic\string\StringUtil::getInstance_0()->getArrayInstance_0();
    }
    public function compareTo_1($o) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
}

\org\osgi\framework\NullServiceReference::jclinit();

