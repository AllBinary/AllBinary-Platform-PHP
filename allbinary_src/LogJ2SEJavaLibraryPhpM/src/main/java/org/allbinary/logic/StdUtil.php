<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic;

class StdUtil extends \java\lang\Object_ {
    public $EMPTY_VECTOR = null;
    public $NULL_TABLE = null;
    public $NULL_MAP = null;
    public static $jci_StdUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_StdUtil) {
            return;
        }
        self::$jci_StdUtil = true;
        self::$instance = (new \org\allbinary\logic\StdUtil())->jinit_StdUtil_0();
    }

    public function initFields_StdUtil() {
        $this->EMPTY_VECTOR = $this->createVector_0();
        $this->NULL_TABLE = $this->createHashtable_0();
        $this->NULL_MAP = $this->createHashMap_0();
        return $this;
    }

    public function jinit_StdUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_StdUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function createStack_0() {
        return (new \org\allbinary\util\ABStack())->jinit_ABStack_0();
    }
    public function createVector_0() {
        return (new \org\allbinary\util\ABVector())->jinit_ABVector_0();
    }
    public function createHashtable_0() {
        return (new \org\allbinary\util\ABHashtable())->jinit_ABHashtable_0();
    }
    public function createHashMap_0() {
        return (new \org\allbinary\util\ABHashMap())->jinit_ABHashMap_0();
    }
}

\org\allbinary\logic\StdUtil::jclinit();

