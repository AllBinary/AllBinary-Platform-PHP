<?php
// Generated Code Do Not Modify
namespace org\allbinary\game;

class GameTypeFactory extends \java\lang\Object_ {
    public $NULL_GAME_TYPE_ARRAY = null;
    public $NONE = null;
    public $SINGLE_PLAYER = null;
    public $MULTI_PLAYER = null;
    public $BOT = null;
    public static $jci_GameTypeFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_GameTypeFactory) {
            return;
        }
        self::$jci_GameTypeFactory = true;
        self::$instance = (new \org\allbinary\game\GameTypeFactory())->jinit_GameTypeFactory_0();
    }

    public function initFields_GameTypeFactory() {
        $this->NULL_GAME_TYPE_ARRAY = \JR::newArray(0, null);
        $this->NONE = (new \org\allbinary\game\GameType())->jinit_GameType_1(\org\allbinary\logic\string\StringUtil::getInstance_0()->NULL_STRING);
        $this->SINGLE_PLAYER = (new \org\allbinary\game\GameType())->jinit_GameType_1('Single Player');
        $this->MULTI_PLAYER = (new \org\allbinary\game\GameType())->jinit_GameType_1('Multi Player');
        $this->BOT = (new \org\allbinary\game\GameType())->jinit_GameType_1('Artificial Player');
        return $this;
    }

    public function jinit_GameTypeFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_GameTypeFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\game\GameTypeFactory::jclinit();

