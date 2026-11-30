<?php
// Generated Code Do Not Modify
namespace org\osgi\framework;

class NullServiceReferenceFactory extends \java\lang\Object_ {
    public $NULL_SERVICE_REFERENCE = null;
    public static $jci_NullServiceReferenceFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_NullServiceReferenceFactory) {
            return;
        }
        self::$jci_NullServiceReferenceFactory = true;
        self::$instance = (new \org\osgi\framework\NullServiceReferenceFactory())->jinit_NullServiceReferenceFactory_0();
    }

    public function initFields_NullServiceReferenceFactory() {
        $this->NULL_SERVICE_REFERENCE = (new \org\osgi\framework\NullServiceReference())->jinit_NullServiceReference_0();
        return $this;
    }

    public function jinit_NullServiceReferenceFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_NullServiceReferenceFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\osgi\framework\NullServiceReferenceFactory::jclinit();

