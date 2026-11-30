<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\paint;

class StatePaintableFactory extends \java\lang\Object_ {
    public static $jci_StatePaintableFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_StatePaintableFactory) {
            return;
        }
        self::$jci_StatePaintableFactory = true;
        self::$instance = (new \org\allbinary\graphics\paint\StatePaintable())->jinit_StatePaintable_0();
    }

    public function initFields_StatePaintableFactory() {
        return $this;
    }

    public function jinit_StatePaintableFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_StatePaintableFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\graphics\paint\StatePaintableFactory::jclinit();

