<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input;

class MotionLaptopDefaultGameInputMapping extends \org\allbinary\game\input\mapping\PersistentInputMapping {
    public static $jci_MotionLaptopDefaultGameInputMapping = false;

    public static function jclinit() {
        if (self::$jci_MotionLaptopDefaultGameInputMapping) {
            return;
        }
        self::$jci_MotionLaptopDefaultGameInputMapping = true;
    }

    public function initFields_MotionLaptopDefaultGameInputMapping() {
        return $this;
    }
    public function jinit_MotionLaptopDefaultGameInputMapping_0() {
        $this->jinit_PersistentInputMapping_1(\org\allbinary\game\configuration\persistance\GamePersistanceStrings::getInstance_0()->DEFAULT_INPUT_MAPPING_RECORD_ID);
        $this->initFields_MotionLaptopDefaultGameInputMapping();
        $pcKeyFactory = \org\allbinary\game\input\PCKeyFactory::getInstance_0();
        $inputToGameKeyMapping = $this->getInputMapping_0();
        $gameKeyFactory = \org\allbinary\game\input\GameKeyFactory::getInstance_0();
        $touchMotionGestureFactory = \org\allbinary\input\motion\gesture\TouchMotionGestureFactory::getInstance_0();
        $basicTouchInputFactory = \org\allbinary\input\motion\button\BasicTouchInputFactory::getInstance_0();
        $inputToGameKeyMapping->add_2($gameKeyFactory->FIRE, $pcKeyFactory->ENTER);
        $inputToGameKeyMapping->add_2($gameKeyFactory->KEY_NUM1, $pcKeyFactory->FOUR);
        $inputToGameKeyMapping->add_2($gameKeyFactory->KEY_NUM1, $pcKeyFactory->_P);
        $inputToGameKeyMapping->add_2($gameKeyFactory->KEY_NUM1, $pcKeyFactory->p);
        $inputToGameKeyMapping->add_2($gameKeyFactory->UP, $pcKeyFactory->DPAD_UP);
        $inputToGameKeyMapping->add_2($gameKeyFactory->DOWN, $pcKeyFactory->DPAD_DOWN);
        $inputToGameKeyMapping->add_2($gameKeyFactory->LEFT, $pcKeyFactory->DPAD_LEFT);
        $inputToGameKeyMapping->add_2($gameKeyFactory->RIGHT, $pcKeyFactory->DPAD_RIGHT);
        $inputToGameKeyMapping->add_2($gameKeyFactory->KEY_NUM7, $pcKeyFactory->_Y);
        $inputToGameKeyMapping->add_2($gameKeyFactory->KEY_NUM9, $pcKeyFactory->_I);
        $inputToGameKeyMapping->add_2($gameKeyFactory->UP, $pcKeyFactory->_U);
        $inputToGameKeyMapping->add_2($gameKeyFactory->LEFT, $pcKeyFactory->_H);
        $inputToGameKeyMapping->add_2($gameKeyFactory->RIGHT, $pcKeyFactory->_J);
        $inputToGameKeyMapping->add_2($gameKeyFactory->DOWN, $pcKeyFactory->_N);
        $inputToGameKeyMapping->add_2($gameKeyFactory->KEY_NUM5, $pcKeyFactory->_M);
        $inputToGameKeyMapping->add_2($gameKeyFactory->KEY_NUM7, $pcKeyFactory->y);
        $inputToGameKeyMapping->add_2($gameKeyFactory->KEY_NUM9, $pcKeyFactory->i);
        $inputToGameKeyMapping->add_2($gameKeyFactory->UP, $pcKeyFactory->u);
        $inputToGameKeyMapping->add_2($gameKeyFactory->LEFT, $pcKeyFactory->h);
        $inputToGameKeyMapping->add_2($gameKeyFactory->RIGHT, $pcKeyFactory->j);
        $inputToGameKeyMapping->add_2($gameKeyFactory->DOWN, $pcKeyFactory->n);
        $inputToGameKeyMapping->add_2($gameKeyFactory->KEY_NUM5, $pcKeyFactory->m);
        $inputToGameKeyMapping->add_2($gameKeyFactory->KEY_NUM7, $pcKeyFactory->_Q);
        $inputToGameKeyMapping->add_2($gameKeyFactory->KEY_NUM9, $pcKeyFactory->_E);
        $inputToGameKeyMapping->add_2($gameKeyFactory->UP, $pcKeyFactory->_W);
        $inputToGameKeyMapping->add_2($gameKeyFactory->LEFT, $pcKeyFactory->_A);
        $inputToGameKeyMapping->add_2($gameKeyFactory->RIGHT, $pcKeyFactory->_D);
        $inputToGameKeyMapping->add_2($gameKeyFactory->DOWN, $pcKeyFactory->_S);
        $inputToGameKeyMapping->add_2($gameKeyFactory->KEY_NUM5, $pcKeyFactory->_X);
        $inputToGameKeyMapping->add_2($gameKeyFactory->KEY_NUM7, $pcKeyFactory->q);
        $inputToGameKeyMapping->add_2($gameKeyFactory->KEY_NUM9, $pcKeyFactory->e);
        $inputToGameKeyMapping->add_2($gameKeyFactory->UP, $pcKeyFactory->w);
        $inputToGameKeyMapping->add_2($gameKeyFactory->LEFT, $pcKeyFactory->a);
        $inputToGameKeyMapping->add_2($gameKeyFactory->RIGHT, $pcKeyFactory->d);
        $inputToGameKeyMapping->add_2($gameKeyFactory->DOWN, $pcKeyFactory->s);
        $inputToGameKeyMapping->add_2($gameKeyFactory->KEY_NUM5, $pcKeyFactory->x);
        $inputToGameKeyMapping->add_2($gameKeyFactory->UP, $touchMotionGestureFactory->UP);
        $inputToGameKeyMapping->add_2($gameKeyFactory->DOWN, $touchMotionGestureFactory->DOWN);
        $inputToGameKeyMapping->add_2($gameKeyFactory->LEFT, $touchMotionGestureFactory->LEFT);
        $inputToGameKeyMapping->add_2($gameKeyFactory->RIGHT, $touchMotionGestureFactory->RIGHT);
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
        $inputToGameKeyMapping->add_2($gameKeyFactory->KEY_NUM3, $pcKeyFactory->THREE);
        $inputToGameKeyMapping->add_2($gameKeyFactory->KEY_NUM0, $pcKeyFactory->ZERO);
        $inputToGameKeyMapping->add_2($gameKeyFactory->KEY_NUM0, $pcKeyFactory->ONE);
        $inputToGameKeyMapping->add_2($gameKeyFactory->KEY_NUM0, $pcKeyFactory->SPACE);
        $inputToGameKeyMapping->add_2($gameKeyFactory->KEY_POUND, $pcKeyFactory->DEL);
        $inputToGameKeyMapping->add_2($gameKeyFactory->KEY_POUND, $pcKeyFactory->TWO);
        $inputToGameKeyMapping->add_2($gameKeyFactory->KEY_STAR, $pcKeyFactory->ESCAPE);
        $inputToGameKeyMapping->add_2($gameKeyFactory->KEY_STAR, $pcKeyFactory->STAR);
        $inputToGameKeyMapping->add_2($gameKeyFactory->LEVEL_DOWN, $pcKeyFactory->COMMA);
        $inputToGameKeyMapping->add_2($gameKeyFactory->LEVEL_UP, $pcKeyFactory->PERIOD);
        return $this;
    }
}

\org\allbinary\game\input\MotionLaptopDefaultGameInputMapping::jclinit();

