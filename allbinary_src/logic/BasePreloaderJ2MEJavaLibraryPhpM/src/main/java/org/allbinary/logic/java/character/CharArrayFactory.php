<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\java\character;

class CharArrayFactory extends \java\lang\Object_ {
    public $zeroCharArray = null;
    public static $jci_CharArrayFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_CharArrayFactory) {
            return;
        }
        self::$jci_CharArrayFactory = true;
        self::$instance = (new \org\allbinary\logic\java\character\CharArrayFactory())->jinit_CharArrayFactory_0();
    }

    public function initFields_CharArrayFactory() {
        $this->zeroCharArray = \JR::newArray(0, 0);
        return $this;
    }

    public function jinit_CharArrayFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_CharArrayFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function getZeroCharArray_0() {
        return $this->zeroCharArray;
    }
}

\org\allbinary\logic\java\character\CharArrayFactory::jclinit();

