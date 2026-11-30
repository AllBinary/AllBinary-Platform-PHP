<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input;

class GameKeyMappingFactory extends \java\lang\Object_ {
    public $intKeyToGameKey = null;
    public static $jci_GameKeyMappingFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_GameKeyMappingFactory) {
            return;
        }
        self::$jci_GameKeyMappingFactory = true;
        self::$instance = \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT;
    }

    public function initFields_GameKeyMappingFactory() {
        $this->intKeyToGameKey = \JR::newArray(\org\allbinary\game\input\InputFactory::getInstance_0()->MAX, null);
        return $this;
    }
    public static function getInstance_0() {
        if ((\JR::same(self::$instance, \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT))) {
            self::$instance = (new \org\allbinary\game\input\GameKeyMappingFactory())->jinit_GameKeyMappingFactory_0();
        }
        return self::$instance;
    }
    public function jinit_GameKeyMappingFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_GameKeyMappingFactory();
        $gameKeyFactory = \org\allbinary\game\input\GameKeyFactory::getInstance_0();
        $this->setGameKey_1($gameKeyFactory->NONE);
        $this->setGameKey_1($gameKeyFactory->UP);
        $this->setGameKey_1($gameKeyFactory->DOWN);
        $this->setGameKey_1($gameKeyFactory->LEFT);
        $this->setGameKey_1($gameKeyFactory->RIGHT);
        $this->setGameKey_1($gameKeyFactory->KEY_POUND);
        $this->setGameKey_1($gameKeyFactory->KEY_STAR);
        $this->setGameKey_1($gameKeyFactory->KEY_NUM0);
        $this->setGameKey_1($gameKeyFactory->KEY_NUM1);
        $this->setGameKey_1($gameKeyFactory->KEY_NUM2);
        $this->setGameKey_1($gameKeyFactory->KEY_NUM3);
        $this->setGameKey_1($gameKeyFactory->KEY_NUM4);
        $this->setGameKey_1($gameKeyFactory->KEY_NUM5);
        $this->setGameKey_1($gameKeyFactory->KEY_NUM6);
        $this->setGameKey_1($gameKeyFactory->KEY_NUM7);
        $this->setGameKey_1($gameKeyFactory->KEY_NUM8);
        $this->setGameKey_1($gameKeyFactory->KEY_NUM9);
        $this->setGameKey_1($gameKeyFactory->GAME_A);
        $this->setGameKey_1($gameKeyFactory->GAME_B);
        $this->setGameKey_1($gameKeyFactory->GAME_C);
        $this->setGameKey_1($gameKeyFactory->GAME_D);
        $this->setGameKey_1($gameKeyFactory->FIRE);
        $this->setGameKey_1($gameKeyFactory->LEVEL_DOWN);
        $this->setGameKey_1($gameKeyFactory->LEVEL_UP);
        return $this;
    }
    public function getGameKey_1($key) {
        return $this->intKeyToGameKey[$key];
    }
    public function setGameKey_1($gameKey) {
        $this->intKeyToGameKey[$gameKey->getId_0()] = $gameKey;
    }
}

\org\allbinary\game\input\GameKeyMappingFactory::jclinit();

