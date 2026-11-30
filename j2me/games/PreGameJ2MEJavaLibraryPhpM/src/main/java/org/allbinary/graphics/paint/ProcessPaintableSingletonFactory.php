<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\paint;

class ProcessPaintableSingletonFactory extends \java\lang\Object_ {
    public static $jci_ProcessPaintableSingletonFactory = false;
    public static $SINGLETON = null;

    public static function jclinit() {
        if (self::$jci_ProcessPaintableSingletonFactory) {
            return;
        }
        self::$jci_ProcessPaintableSingletonFactory = true;
        self::$SINGLETON = (new \org\allbinary\graphics\paint\ProcessPaintable())->jinit_ProcessPaintable_0();
    }

    public function initFields_ProcessPaintableSingletonFactory() {
        return $this;
    }
    public function jinit_ProcessPaintableSingletonFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_ProcessPaintableSingletonFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$SINGLETON;
    }
}

\org\allbinary\graphics\paint\ProcessPaintableSingletonFactory::jclinit();

