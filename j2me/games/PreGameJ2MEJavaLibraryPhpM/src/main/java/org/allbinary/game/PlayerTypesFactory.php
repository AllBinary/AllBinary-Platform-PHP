<?php
// Generated Code Do Not Modify
namespace org\allbinary\game;

class PlayerTypesFactory extends \java\lang\Object_ {
    public $PLAYER_TYPE_ONE = null;
    public $PLAYER_TYPE_TWO = null;
    public $PLAYER_TYPE_THREE = null;
    public static $jci_PlayerTypesFactory = false;
    public static $SINGLETON = null;

    public static function jclinit() {
        if (self::$jci_PlayerTypesFactory) {
            return;
        }
        self::$jci_PlayerTypesFactory = true;
        self::$SINGLETON = (new \org\allbinary\game\PlayerTypesFactory())->jinit_PlayerTypesFactory_0();
    }

    public function initFields_PlayerTypesFactory() {
        $this->PLAYER_TYPE_ONE = (new \org\allbinary\game\PlayerType())->jinit_PlayerType_2('Player Type One', 0);
        $this->PLAYER_TYPE_TWO = (new \org\allbinary\game\PlayerType())->jinit_PlayerType_2('Player Type Two', 1);
        $this->PLAYER_TYPE_THREE = (new \org\allbinary\game\PlayerType())->jinit_PlayerType_2('Player Type Three', 2);
        return $this;
    }

    public function jinit_PlayerTypesFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_PlayerTypesFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$SINGLETON;
    }
}

\org\allbinary\game\PlayerTypesFactory::jclinit();

