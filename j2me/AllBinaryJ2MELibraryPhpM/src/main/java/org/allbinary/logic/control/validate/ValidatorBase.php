<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\control\validate;

class ValidatorBase extends \java\lang\Object_ implements \org\allbinary\logic\control\validate\ValidatorBaseInterface {
    public static $jci_ValidatorBase = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ValidatorBase) {
            return;
        }
        self::$jci_ValidatorBase = true;
        self::$instance = (new \org\allbinary\logic\control\validate\ValidatorBase())->jinit_ValidatorBase_0();
    }

    public function initFields_ValidatorBase() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_ValidatorBase_0() {
        $this->jinit_Object_0();
        $this->initFields_ValidatorBase();
        return $this;
    }
    public function isValid_0() {
        return \org\allbinary\logic\java\bool\BooleanFactory::getInstance_0()->TRUE;
    }
    public function validationInfo_0() {
        return \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
    }
    public function toHashtable_0() {
        return \org\allbinary\logic\StdUtil::getInstance_0()->NULL_TABLE;
    }
    public function toList_0() {
        return \org\allbinary\util\BasicArrayListUtil::getInstance_0()->getImmutableInstance_0();
    }
}

\org\allbinary\logic\control\validate\ValidatorBase::jclinit();

