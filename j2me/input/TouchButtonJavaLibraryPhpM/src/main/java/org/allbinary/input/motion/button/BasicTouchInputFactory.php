<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\motion\button;

class BasicTouchInputFactory extends \java\lang\Object_ {
    public $logUtil = null;
    public $SPECIAL_BUTTON_SEVEN_TESTING_ONLY = null;
    public $SPECIAL_BUTTON_EIGHT_TESTING_ONLY = null;
    public $SPECIAL_BUTTON_SIX = null;
    public $SPECIAL_BUTTON_FIVE = null;
    public $SPECIAL_BUTTON_FOUR = null;
    public $SPECIAL_BUTTON_THREE = null;
    public $SPECIAL_BUTTON_TWO = null;
    public $SPECIAL_BUTTON_ONE = null;
    public $UP = null;
    public $LEFT = null;
    public $RIGHT = null;
    public $DOWN = null;
    public $NONE = null;
    public $initialized = false;
    public $list = null;
    public static $jci_BasicTouchInputFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_BasicTouchInputFactory) {
            return;
        }
        self::$jci_BasicTouchInputFactory = true;
        self::$instance = \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT;
    }

    public function initFields_BasicTouchInputFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->initialized = false;
        $this->list = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $this;
    }
    public static function getInstance_0() {
        if ((\JR::same(self::$instance, \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT))) {
            self::$instance = (new \org\allbinary\input\motion\button\BasicTouchInputFactory())->jinit_BasicTouchInputFactory_0();
        }
        return self::$instance;
    }
    public function jinit_BasicTouchInputFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_BasicTouchInputFactory();
        $MAX = \org\allbinary\game\input\InputFactory::getInstance_0()->MAX;
        $this->SPECIAL_BUTTON_SEVEN_TESTING_ONLY = (new \org\allbinary\input\motion\button\TouchButtonInput())->jinit_TouchButtonInput_2(\JR::i32($MAX - 41), 'Button 7 - Testing Only May Cross Over Key Values');
        $this->SPECIAL_BUTTON_EIGHT_TESTING_ONLY = (new \org\allbinary\input\motion\button\TouchButtonInput())->jinit_TouchButtonInput_2(\JR::i32($MAX - 42), 'Button 8 - Testing Only May Cross Over Key Values');
        $this->SPECIAL_BUTTON_SIX = (new \org\allbinary\input\motion\button\TouchButtonInput())->jinit_TouchButtonInput_2(\JR::i32($MAX - 30), 'Button 6');
        $this->SPECIAL_BUTTON_FIVE = (new \org\allbinary\input\motion\button\TouchButtonInput())->jinit_TouchButtonInput_2(\JR::i32($MAX - 31), 'Button 5');
        $this->SPECIAL_BUTTON_FOUR = (new \org\allbinary\input\motion\button\TouchButtonInput())->jinit_TouchButtonInput_2(\JR::i32($MAX - 32), 'Button 4');
        $this->SPECIAL_BUTTON_THREE = (new \org\allbinary\input\motion\button\TouchButtonInput())->jinit_TouchButtonInput_2(\JR::i32($MAX - 33), 'Button 3');
        $this->SPECIAL_BUTTON_TWO = (new \org\allbinary\input\motion\button\TouchButtonInput())->jinit_TouchButtonInput_2(\JR::i32($MAX - 34), 'Button 2');
        $this->SPECIAL_BUTTON_ONE = (new \org\allbinary\input\motion\button\TouchButtonInput())->jinit_TouchButtonInput_2(\JR::i32($MAX - 35), 'Button 1');
        $this->UP = (new \org\allbinary\input\motion\button\TouchButtonInput())->jinit_TouchButtonInput_2(\JR::i32($MAX - 36), 'Up Button');
        $this->LEFT = (new \org\allbinary\input\motion\button\TouchButtonInput())->jinit_TouchButtonInput_2(\JR::i32($MAX - 37), 'Left Button');
        $this->RIGHT = (new \org\allbinary\input\motion\button\TouchButtonInput())->jinit_TouchButtonInput_2(\JR::i32($MAX - 38), 'Right Button');
        $this->DOWN = (new \org\allbinary\input\motion\button\TouchButtonInput())->jinit_TouchButtonInput_2(\JR::i32($MAX - 39), 'Down Button');
        $this->NONE = (new \org\allbinary\input\motion\button\TouchButtonInput())->jinit_TouchButtonInput_2(\JR::i32($MAX - 40), 'No Button');
        return $this;
    }
    public function init_1($inputToGameKeyMapping) {
        if ((!$this->initialized)) {
            $this->initialized = true;
            $this->list->add_1($this->UP);
            $this->list->add_1($this->LEFT);
            $this->list->add_1($this->RIGHT);
            $this->list->add_1($this->DOWN);
            $this->list->add_1($this->SPECIAL_BUTTON_TWO);
            $this->list->add_1($this->SPECIAL_BUTTON_FOUR);
            $this->list->add_1($this->SPECIAL_BUTTON_THREE);
            $this->list->add_1($this->SPECIAL_BUTTON_ONE);
            $this->list->add_1($this->SPECIAL_BUTTON_FIVE);
            $this->list->add_1($this->SPECIAL_BUTTON_SIX);
            $this->list->add_1($this->SPECIAL_BUTTON_SIX);
            $this->list->add_1($this->SPECIAL_BUTTON_SEVEN_TESTING_ONLY);
            $this->list->add_1($this->SPECIAL_BUTTON_EIGHT_TESTING_ONLY);
            $this->updateAllFromList_2($this->list, $inputToGameKeyMapping);
        }
    }
    public function updateAll_1($inputToGameKeyMapping) {
        $this->updateAllFromList_2($this->list, $inputToGameKeyMapping);
    }
    public function updateAllFromList_2($list, $inputToGameKeyMapping) {
        $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1(\org\allbinary\string\CommonLabels::getInstance_0()->START_LABEL)->appendint_1($list->size_0())->toString_0(), $this, 'updateAll');
        $touchButtonInput = null;
        $index = \JR::i32($list->size_0() - 1);
        for (; ($index >= 0); $index = \JR::i32($index - 1)) {
            $touchButtonInput = $list->objectArray[$index];
            $touchButtonInput->update_1($inputToGameKeyMapping);
        }
    }
    public function getList_0() {
        return $this->list;
    }
}

\org\allbinary\input\motion\button\BasicTouchInputFactory::jclinit();

