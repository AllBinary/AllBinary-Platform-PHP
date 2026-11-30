<?php
// Generated Code Do Not Modify
namespace org\allbinary\graph;

class E extends \java\lang\Object_ {
    public static $jci_E = false;
    public static $e = null;

    public static function jclinit() {
        if (self::$jci_E) {
            return;
        }
        self::$jci_E = true;
        self::$e = (new \org\allbinary\graph\E())->jinit_E_0();
    }

    public function initFields_E() {
        return $this;
    }

    public function jinit_E_0() {
        $this->jinit_Object_0();
        $this->initFields_E();
        return $this;
    }
    public function newInstance_0() {
        return self::$e;
    }
}

\org\allbinary\graph\E::jclinit();

