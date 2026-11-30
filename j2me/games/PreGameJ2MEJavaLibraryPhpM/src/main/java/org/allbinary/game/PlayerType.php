<?php
// Generated Code Do Not Modify
namespace org\allbinary\game;

class PlayerType extends \java\lang\Object_ {
    public $id = 0;
    public $name = null;
    public static $jci_PlayerType = false;

    public static function jclinit() {
        if (self::$jci_PlayerType) {
            return;
        }
        self::$jci_PlayerType = true;
    }

    public function initFields_PlayerType() {
        $this->name = \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
        return $this;
    }
    public function jinit_PlayerType_2($name, $value) {
        $this->jinit_Object_0();
        $this->initFields_PlayerType();
        $this->name = $name;
        $this->id = $value;
        return $this;
    }
    public function getId_0() {
        return $this->id;
    }
    public function getName_0() {
        return $this->name;
    }
    public function toString_0() {
        return $this->getName_0();
    }
}

\org\allbinary\game\PlayerType::jclinit();

