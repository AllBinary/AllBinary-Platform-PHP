<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input;

class NormalJ2MEDefaultGameInputMapping extends \org\allbinary\game\input\mapping\PersistentInputMapping {
    public static $jci_NormalJ2MEDefaultGameInputMapping = false;

    public static function jclinit() {
        if (self::$jci_NormalJ2MEDefaultGameInputMapping) {
            return;
        }
        self::$jci_NormalJ2MEDefaultGameInputMapping = true;
    }

    public function initFields_NormalJ2MEDefaultGameInputMapping() {
        return $this;
    }
    public function jinit_NormalJ2MEDefaultGameInputMapping_0() {
        $this->jinit_PersistentInputMapping_1(\org\allbinary\game\configuration\persistance\GamePersistanceStrings::getInstance_0()->DEFAULT_INPUT_MAPPING_RECORD_ID);
        $this->initFields_NormalJ2MEDefaultGameInputMapping();
        $inputToGameKeyMapping = $this->getInputMapping_0();
        $gameKeyFactory = \org\allbinary\game\input\GameKeyFactory::getInstance_0();
        $inputToGameKeyMapping->add_2($gameKeyFactory->UP, $gameKeyFactory->KEY_NUM2);
        $inputToGameKeyMapping->add_2($gameKeyFactory->LEFT, $gameKeyFactory->KEY_NUM4);
        $inputToGameKeyMapping->add_2($gameKeyFactory->RIGHT, $gameKeyFactory->KEY_NUM6);
        $inputToGameKeyMapping->add_2($gameKeyFactory->DOWN, $gameKeyFactory->KEY_NUM8);
        $inputToGameKeyMapping->add_2($gameKeyFactory->KEY_NUM1, $gameKeyFactory->GAME_A);
        $inputToGameKeyMapping->add_2($gameKeyFactory->KEY_NUM3, $gameKeyFactory->GAME_B);
        $inputToGameKeyMapping->add_2($gameKeyFactory->KEY_NUM7, $gameKeyFactory->GAME_C);
        $inputToGameKeyMapping->add_2($gameKeyFactory->KEY_NUM9, $gameKeyFactory->GAME_D);
        $inputToGameKeyMapping->add_2($gameKeyFactory->LEVEL_DOWN, $gameKeyFactory->LEVEL_DOWN);
        $inputToGameKeyMapping->add_2($gameKeyFactory->LEVEL_UP, $gameKeyFactory->LEVEL_UP);
        $inputToGameKeyMapping->add_2($gameKeyFactory->UP, $gameKeyFactory->UP);
        $inputToGameKeyMapping->add_2($gameKeyFactory->DOWN, $gameKeyFactory->DOWN);
        $inputToGameKeyMapping->add_2($gameKeyFactory->LEFT, $gameKeyFactory->LEFT);
        $inputToGameKeyMapping->add_2($gameKeyFactory->RIGHT, $gameKeyFactory->RIGHT);
        $inputToGameKeyMapping->add_2($gameKeyFactory->KEY_POUND, $gameKeyFactory->KEY_POUND);
        $inputToGameKeyMapping->add_2($gameKeyFactory->KEY_STAR, $gameKeyFactory->KEY_STAR);
        $inputToGameKeyMapping->add_2($gameKeyFactory->KEY_NUM1, $gameKeyFactory->KEY_NUM1);
        $inputToGameKeyMapping->add_2($gameKeyFactory->KEY_NUM3, $gameKeyFactory->KEY_NUM3);
        $inputToGameKeyMapping->add_2($gameKeyFactory->KEY_NUM5, $gameKeyFactory->KEY_NUM5);
        $inputToGameKeyMapping->add_2($gameKeyFactory->KEY_NUM7, $gameKeyFactory->KEY_NUM7);
        $inputToGameKeyMapping->add_2($gameKeyFactory->KEY_NUM9, $gameKeyFactory->KEY_NUM9);
        $inputToGameKeyMapping->add_2($gameKeyFactory->KEY_NUM0, $gameKeyFactory->KEY_NUM0);
        $inputToGameKeyMapping->add_2($gameKeyFactory->KEY_NUM1, $gameKeyFactory->FIRE);
        return $this;
    }
}

\org\allbinary\game\input\NormalJ2MEDefaultGameInputMapping::jclinit();

