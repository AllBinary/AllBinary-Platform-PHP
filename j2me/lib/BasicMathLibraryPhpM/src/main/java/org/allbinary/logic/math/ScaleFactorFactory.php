<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\math;

class ScaleFactorFactory extends \java\lang\Object_ {
    public $DEFAULT_SCALE_FACTOR = 0;
    public $DEFAULT_SCALE_VALUE = 0;
    public static $jci_ScaleFactorFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ScaleFactorFactory) {
            return;
        }
        self::$jci_ScaleFactorFactory = true;
        self::$instance = (new \org\allbinary\logic\math\ScaleFactorFactory())->jinit_ScaleFactorFactory_0();
    }

    public function initFields_ScaleFactorFactory() {
        $this->DEFAULT_SCALE_FACTOR = 10;
        $this->DEFAULT_SCALE_VALUE = 1024;
        return $this;
    }

    public function jinit_ScaleFactorFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_ScaleFactorFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\logic\math\ScaleFactorFactory::jclinit();

