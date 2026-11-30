<?php
// Generated Code Do Not Modify
namespace org\osgi\framework;

class BaseServiceReference extends \java\lang\Object_ implements \org\osgi\framework\ServiceReference {
    public static $jci_BaseServiceReference = false;

    public static function jclinit() {
        if (self::$jci_BaseServiceReference) {
            return;
        }
        self::$jci_BaseServiceReference = true;
    }

    public function initFields_BaseServiceReference() {
        return $this;
    }

    public function jinit_BaseServiceReference_0() {
        $this->jinit_Object_0();
        $this->initFields_BaseServiceReference();
        return $this;
    }
    public function getProperty_1($key) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function getPropertyKeys_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function compareTo_1($o) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
}

\org\osgi\framework\BaseServiceReference::jclinit();

