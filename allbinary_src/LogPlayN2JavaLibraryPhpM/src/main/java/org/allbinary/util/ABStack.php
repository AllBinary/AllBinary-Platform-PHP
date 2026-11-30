<?php
// Generated Code Do Not Modify
namespace org\allbinary\util;

class ABStack extends \java\util\Stack {
    public static $jci_ABStack = false;

    public static function jclinit() {
        if (self::$jci_ABStack) {
            return;
        }
        self::$jci_ABStack = true;
    }

    public function initFields_ABStack() {
        return $this;
    }

    public function jinit_ABStack_0() {
        $this->jinit_Stack_0();
        $this->initFields_ABStack();
        return $this;
    }
    public function push_1_E($item) {
        return parent::push_1($item);
    }
    public function pop_0() {
        return parent::pop_0();
    }
    public function peek_0() {
        return parent::peek_0();
    }
    public function empty_0() {
        return parent::empty_0();
    }
    public function search_1($obj) {
        return parent::search_1($obj);
    }
    public function removeElement_1($obj) {
        return parent::removeElement_1($obj);
    }
    public function push_1_Any($a1) {
        return parent::push_1($a1);
    }
    public function push_1($a1) {
        return $this->push_1_E($a1);
    }
}

\org\allbinary\util\ABStack::jclinit();

