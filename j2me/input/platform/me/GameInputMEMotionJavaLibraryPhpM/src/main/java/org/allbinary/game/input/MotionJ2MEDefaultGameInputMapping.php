<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input;

class MotionJ2MEDefaultGameInputMapping extends \org\allbinary\game\input\mapping\PersistentInputMapping {
    public static $jci_MotionJ2MEDefaultGameInputMapping = false;

    public static function jclinit() {
        if (self::$jci_MotionJ2MEDefaultGameInputMapping) {
            return;
        }
        self::$jci_MotionJ2MEDefaultGameInputMapping = true;
    }

    public function initFields_MotionJ2MEDefaultGameInputMapping() {
        return $this;
    }
    public function jinit_MotionJ2MEDefaultGameInputMapping_0() {
        $this->jinit_PersistentInputMapping_1(\org\allbinary\game\configuration\persistance\GamePersistanceStrings::getInstance_0()->DEFAULT_INPUT_MAPPING_RECORD_ID);
        $this->initFields_MotionJ2MEDefaultGameInputMapping();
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
        $inputToGameKeyMapping->add_2($gameKeyFactory->UP, \org\allbinary\input\motion\gesture\TouchMotionGestureFactory::getInstance_0()->UP);
        $inputToGameKeyMapping->add_2($gameKeyFactory->DOWN, \org\allbinary\input\motion\gesture\TouchMotionGestureFactory::getInstance_0()->DOWN);
        $inputToGameKeyMapping->add_2($gameKeyFactory->LEFT, \org\allbinary\input\motion\gesture\TouchMotionGestureFactory::getInstance_0()->LEFT);
        $inputToGameKeyMapping->add_2($gameKeyFactory->RIGHT, \org\allbinary\input\motion\gesture\TouchMotionGestureFactory::getInstance_0()->RIGHT);
        $basicTouchInputFactory = \org\allbinary\input\motion\button\BasicTouchInputFactory::getInstance_0();
        $inputToGameKeyMapping->add_2($gameKeyFactory->UP, $basicTouchInputFactory->UP);
        $inputToGameKeyMapping->add_2($gameKeyFactory->LEFT, $basicTouchInputFactory->LEFT);
        $inputToGameKeyMapping->add_2($gameKeyFactory->RIGHT, $basicTouchInputFactory->RIGHT);
        $inputToGameKeyMapping->add_2($gameKeyFactory->DOWN, $basicTouchInputFactory->DOWN);
        $inputToGameKeyMapping->add_2($gameKeyFactory->KEY_NUM0, $basicTouchInputFactory->SPECIAL_BUTTON_FIVE);
        $inputToGameKeyMapping->add_2($gameKeyFactory->KEY_NUM7, $basicTouchInputFactory->SPECIAL_BUTTON_FOUR);
        $inputToGameKeyMapping->add_2($gameKeyFactory->KEY_NUM9, $basicTouchInputFactory->SPECIAL_BUTTON_THREE);
        $inputToGameKeyMapping->add_2($gameKeyFactory->KEY_NUM1, $basicTouchInputFactory->SPECIAL_BUTTON_TWO);
        $inputToGameKeyMapping->add_2($gameKeyFactory->KEY_NUM3, $basicTouchInputFactory->SPECIAL_BUTTON_ONE);
        $inputToGameKeyMapping->add_2($gameKeyFactory->KEY_NUM2, $basicTouchInputFactory->SPECIAL_BUTTON_SIX);
        return $this;
    }
}

\org\allbinary\game\input\MotionJ2MEDefaultGameInputMapping::jclinit();

