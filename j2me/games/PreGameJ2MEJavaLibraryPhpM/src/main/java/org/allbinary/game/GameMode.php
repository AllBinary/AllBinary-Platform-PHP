<?php
// Generated Code Do Not Modify
namespace org\allbinary\game;

class GameMode extends \java\lang\Object_ {
    public $name = null;
    public static $jci_GameMode = false;
    public static $NONE = null;
    public static $SERVER = null;
    public static $CLIENT = null;

    public static function jclinit() {
        if (self::$jci_GameMode) {
            return;
        }
        self::$jci_GameMode = true;
        self::$NONE = (new \org\allbinary\game\GameMode())->jinit_GameMode_1(\org\allbinary\logic\string\StringUtil::getInstance_0()->NULL_STRING);
        self::$SERVER = (new \org\allbinary\game\GameMode())->jinit_GameMode_1('Server');
        self::$CLIENT = (new \org\allbinary\game\GameMode())->jinit_GameMode_1('Client');
    }

    public function initFields_GameMode() {
        $this->name = \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
        return $this;
    }
    public function jinit_GameMode_1($name) {
        $this->jinit_Object_0();
        $this->initFields_GameMode();
        $this->setName_1($name);
        return $this;
    }
    public function setName_1($name) {
        $this->name = $name;
    }
    public function getName_0() {
        return $this->name;
    }
    public function toString_0() {
        return $this->getName_0();
    }
}

\org\allbinary\game\GameMode::jclinit();

