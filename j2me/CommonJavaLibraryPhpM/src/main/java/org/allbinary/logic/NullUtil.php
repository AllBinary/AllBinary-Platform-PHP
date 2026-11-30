<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic;

class NullUtil extends \java\lang\Object_ {
    public $NULL_OBJECT = null;
    public $NULL_CLASS = null;
    public $NULL_OBJECT_ARRAY = null;
    public $NULL_CHAR_ARRAY = null;
    public $NULL_BYTE_ARRAY = null;
    public $NULL_SHORT_ARRAY_ARRAY = null;
    public $NULL_INT_ARRAY = null;
    public $NULL_INT_ARRAY_ARRAY = null;
    public $NULL_INT_ARRAY_ARRAY_ARRAY = null;
    public $NULL_FLOAT_ARRAY = null;
    public static $jci_NullUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_NullUtil) {
            return;
        }
        self::$jci_NullUtil = true;
        self::$instance = (new \org\allbinary\logic\NullUtil())->jinit_NullUtil_0();
    }

    public function initFields_NullUtil() {
        $this->NULL_OBJECT = (new \java\lang\Object_())->jinit_Object_0();
        $this->NULL_CLASS = \JR::getClass($this->NULL_OBJECT);
        $this->NULL_OBJECT_ARRAY = \JR::newArray(0, null);
        $this->NULL_CHAR_ARRAY = \JR::newArray(0, 0);
        $this->NULL_BYTE_ARRAY = \JR::newArray(0, 0);
        $this->NULL_SHORT_ARRAY_ARRAY = \JR::newArray2(0, 0, 0);
        $this->NULL_INT_ARRAY = \JR::newArray(0, 0);
        $this->NULL_INT_ARRAY_ARRAY = \JR::newArray2(0, 0, 0);
        $this->NULL_INT_ARRAY_ARRAY_ARRAY = \JR::newArray3(0, 0, 0, 0);
        $this->NULL_FLOAT_ARRAY = \JR::newArray(0, 0.0);
        return $this;
    }

    public function jinit_NullUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_NullUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\logic\NullUtil::jclinit();

