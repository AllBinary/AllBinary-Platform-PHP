<?php
// Generated Code Do Not Modify
namespace org\allbinary\android;

class AndroidInfoFactory extends \java\lang\Object_ {
    public $version = 0;
    public static $jci_AndroidInfoFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_AndroidInfoFactory) {
            return;
        }
        self::$jci_AndroidInfoFactory = true;
        self::$instance = (new \org\allbinary\android\AndroidInfoFactory())->jinit_AndroidInfoFactory_0();
    }

    public function initFields_AndroidInfoFactory() {
        $this->version = \java\lang\Integer::parseInt_1(\android\os\Build::$VERSION->SDK);
        return $this;
    }

    public function jinit_AndroidInfoFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_AndroidInfoFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function getVersion_0() {
        return $this->version;
    }
}

\org\allbinary\android\AndroidInfoFactory::jclinit();

