<?php
// Generated Code Do Not Modify
namespace org\allbinary\thread;

class ThreadPoolStrings extends \java\lang\Object_ {
    public $ADD_TASK = null;
    public $START_TASK = null;
    public $COMPLETE_TASK = null;
    public static $jci_ThreadPoolStrings = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ThreadPoolStrings) {
            return;
        }
        self::$jci_ThreadPoolStrings = true;
        self::$instance = (new \org\allbinary\thread\ThreadPoolStrings())->jinit_ThreadPoolStrings_0();
    }

    public function initFields_ThreadPoolStrings() {
        $this->ADD_TASK = 'addTask';
        $this->START_TASK = 'Started Task: ';
        $this->COMPLETE_TASK = 'Completed Task: ';
        return $this;
    }

    public function jinit_ThreadPoolStrings_0() {
        $this->jinit_Object_0();
        $this->initFields_ThreadPoolStrings();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\thread\ThreadPoolStrings::jclinit();

