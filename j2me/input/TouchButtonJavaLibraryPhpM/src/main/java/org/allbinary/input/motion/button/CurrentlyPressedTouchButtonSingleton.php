<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\motion\button;

class CurrentlyPressedTouchButtonSingleton extends \java\lang\Object_ {
    public $list = null;
    public static $jci_CurrentlyPressedTouchButtonSingleton = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_CurrentlyPressedTouchButtonSingleton) {
            return;
        }
        self::$jci_CurrentlyPressedTouchButtonSingleton = true;
        self::$instance = (new \org\allbinary\input\motion\button\CurrentlyPressedTouchButtonSingleton())->jinit_CurrentlyPressedTouchButtonSingleton_0();
    }

    public function initFields_CurrentlyPressedTouchButtonSingleton() {
        $this->list = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_CurrentlyPressedTouchButtonSingleton_0() {
        $this->jinit_Object_0();
        $this->initFields_CurrentlyPressedTouchButtonSingleton();
        return $this;
    }
    public function size_0() {
        return $this->list->size_0();
    }
    public function removeAt_1($index) {
        return $this->list->removeAt_1($index);
    }
    public function remove_1($touchButtonInput) {
        return $this->list->remove_1($touchButtonInput);
    }
    public function get_1($index) {
        return $this->list->objectArray[$index];
    }
    public function contains_1($touchButtonInput) {
        return $this->list->contains_1($touchButtonInput);
    }
    public function add_1($touchButtonInput) {
        $this->list->add_1($touchButtonInput);
    }
}

\org\allbinary\input\motion\button\CurrentlyPressedTouchButtonSingleton::jclinit();

