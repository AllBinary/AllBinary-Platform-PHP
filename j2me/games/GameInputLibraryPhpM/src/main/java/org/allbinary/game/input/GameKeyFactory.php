<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input;

class GameKeyFactory extends \java\lang\Object_ {
    public $NONE = null;
    public $UP = null;
    public $DOWN = null;
    public $LEFT = null;
    public $RIGHT = null;
    public $KEY_POUND = null;
    public $KEY_STAR = null;
    public $KEY_NUM0 = null;
    public $KEY_NUM1 = null;
    public $KEY_NUM2 = null;
    public $KEY_NUM3 = null;
    public $KEY_NUM4 = null;
    public $KEY_NUM5 = null;
    public $KEY_NUM6 = null;
    public $KEY_NUM7 = null;
    public $KEY_NUM8 = null;
    public $KEY_NUM9 = null;
    public $GAME_A = null;
    public $GAME_B = null;
    public $GAME_C = null;
    public $GAME_D = null;
    public $FIRE = null;
    public $LEVEL_DOWN = null;
    public $LEVEL_UP = null;
    public static $jci_GameKeyFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_GameKeyFactory) {
            return;
        }
        self::$jci_GameKeyFactory = true;
        self::$instance = \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT;
    }

    public function initFields_GameKeyFactory() {
        $this->NONE = (new \org\allbinary\game\input\GameKey())->jinit_GameKey_2(\JR::i32(\org\allbinary\game\input\InputFactory::getInstance_0()->MAX - 1), 'None');
        $this->UP = (new \org\allbinary\game\input\GameKey())->jinit_GameKey_2(\javax\microedition\lcdui\Canvas::$UP, \org\allbinary\string\CommonPhoneStrings::getInstance_0()->UP);
        $this->DOWN = (new \org\allbinary\game\input\GameKey())->jinit_GameKey_2(\javax\microedition\lcdui\Canvas::$DOWN, \org\allbinary\string\CommonPhoneStrings::getInstance_0()->DOWN);
        $this->LEFT = (new \org\allbinary\game\input\GameKey())->jinit_GameKey_2(\javax\microedition\lcdui\Canvas::$LEFT, \org\allbinary\string\CommonPhoneStrings::getInstance_0()->LEFT);
        $this->RIGHT = (new \org\allbinary\game\input\GameKey())->jinit_GameKey_2(\javax\microedition\lcdui\Canvas::$RIGHT, \org\allbinary\string\CommonPhoneStrings::getInstance_0()->RIGHT);
        $this->KEY_POUND = (new \org\allbinary\game\input\GameKey())->jinit_GameKey_2(\javax\microedition\lcdui\Canvas::$KEY_POUND, 'POUND');
        $this->KEY_STAR = (new \org\allbinary\game\input\GameKey())->jinit_GameKey_2(\javax\microedition\lcdui\Canvas::$KEY_STAR, 'STAR');
        $this->KEY_NUM0 = (new \org\allbinary\game\input\GameKey())->jinit_GameKey_2(\javax\microedition\lcdui\Canvas::$KEY_NUM0, \org\allbinary\string\CommonPhoneStrings::getInstance_0()->ZERO);
        $this->KEY_NUM1 = (new \org\allbinary\game\input\GameKey())->jinit_GameKey_2(\javax\microedition\lcdui\Canvas::$KEY_NUM1, \org\allbinary\string\CommonPhoneStrings::getInstance_0()->ONE);
        $this->KEY_NUM2 = (new \org\allbinary\game\input\GameKey())->jinit_GameKey_2(\javax\microedition\lcdui\Canvas::$KEY_NUM2, \org\allbinary\string\CommonPhoneStrings::getInstance_0()->TWO);
        $this->KEY_NUM3 = (new \org\allbinary\game\input\GameKey())->jinit_GameKey_2(\javax\microedition\lcdui\Canvas::$KEY_NUM3, \org\allbinary\string\CommonPhoneStrings::getInstance_0()->THREE);
        $this->KEY_NUM4 = (new \org\allbinary\game\input\GameKey())->jinit_GameKey_2(\javax\microedition\lcdui\Canvas::$KEY_NUM4, \org\allbinary\string\CommonPhoneStrings::getInstance_0()->FOUR);
        $this->KEY_NUM5 = (new \org\allbinary\game\input\GameKey())->jinit_GameKey_2(\javax\microedition\lcdui\Canvas::$KEY_NUM5, \org\allbinary\string\CommonPhoneStrings::getInstance_0()->FIVE);
        $this->KEY_NUM6 = (new \org\allbinary\game\input\GameKey())->jinit_GameKey_2(\javax\microedition\lcdui\Canvas::$KEY_NUM6, \org\allbinary\string\CommonPhoneStrings::getInstance_0()->SIX);
        $this->KEY_NUM7 = (new \org\allbinary\game\input\GameKey())->jinit_GameKey_2(\javax\microedition\lcdui\Canvas::$KEY_NUM7, \org\allbinary\string\CommonPhoneStrings::getInstance_0()->SEVEN);
        $this->KEY_NUM8 = (new \org\allbinary\game\input\GameKey())->jinit_GameKey_2(\javax\microedition\lcdui\Canvas::$KEY_NUM8, \org\allbinary\string\CommonPhoneStrings::getInstance_0()->EIGHT);
        $this->KEY_NUM9 = (new \org\allbinary\game\input\GameKey())->jinit_GameKey_2(\javax\microedition\lcdui\Canvas::$KEY_NUM9, \org\allbinary\string\CommonPhoneStrings::getInstance_0()->NINE);
        $this->GAME_A = (new \org\allbinary\game\input\GameKey())->jinit_GameKey_2(\javax\microedition\lcdui\Canvas::$GAME_A, 'Game A');
        $this->GAME_B = (new \org\allbinary\game\input\GameKey())->jinit_GameKey_2(\javax\microedition\lcdui\Canvas::$GAME_B, 'Game B');
        $this->GAME_C = (new \org\allbinary\game\input\GameKey())->jinit_GameKey_2(\javax\microedition\lcdui\Canvas::$GAME_C, 'Game C');
        $this->GAME_D = (new \org\allbinary\game\input\GameKey())->jinit_GameKey_2(\javax\microedition\lcdui\Canvas::$GAME_D, 'Game D');
        $this->FIRE = (new \org\allbinary\game\input\GameKey())->jinit_GameKey_2(\javax\microedition\lcdui\Canvas::$FIRE, \org\allbinary\string\CommonPhoneStrings::getInstance_0()->FIRE);
        $this->LEVEL_DOWN = (new \org\allbinary\game\input\GameKey())->jinit_GameKey_2(\JR::arith('PLUS', \javax\microedition\lcdui\Canvas::$KEY_NUM9, 1), 'Cheat Level Up');
        $this->LEVEL_UP = (new \org\allbinary\game\input\GameKey())->jinit_GameKey_2(\JR::arith('PLUS', \javax\microedition\lcdui\Canvas::$KEY_NUM9, 2), 'Cheat Level Down');
        return $this;
    }

    public function jinit_GameKeyFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_GameKeyFactory();
        return $this;
    }
    public static function getInstance_0() {
        if ((\JR::same(self::$instance, \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT))) {
            self::$instance = (new \org\allbinary\game\input\GameKeyFactory())->jinit_GameKeyFactory_0();
        }
        return self::$instance;
    }
}

\org\allbinary\game\input\GameKeyFactory::jclinit();

