<?php
// Generated Code Do Not Modify
namespace org\allbinary\debug;

class DebugFactory extends \java\lang\Object_ {
    public static $jci_DebugFactory = false;

    public static function jclinit() {
        if (self::$jci_DebugFactory) {
            return;
        }
        self::$jci_DebugFactory = true;
    }

    public function initFields_DebugFactory() {
        return $this;
    }

    public function jinit_DebugFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_DebugFactory();
        return $this;
    }
    public static function getInstance_0() {
        return \org\allbinary\debug\NoDebug::getInstance_0();
    }
}

\org\allbinary\debug\DebugFactory::jclinit();

