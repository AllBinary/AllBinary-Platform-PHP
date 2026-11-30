<?php
// Generated Code Do Not Modify
namespace org\allbinary\string;

class CommonStateStrings extends \java\lang\Object_ {
    public $CONTEXT = null;
    public $FINISH = null;
    public $CREATE = null;
    public $START = null;
    public $RESTART = null;
    public $RESUME = null;
    public $PAUSE = null;
    public $STOP = null;
    public $DESTROY = null;
    public $BIND = null;
    public $ON_SAVE_INSTANCE_STATE = null;
    public $ON_START_COMMAND = null;
    public static $jci_CommonStateStrings = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_CommonStateStrings) {
            return;
        }
        self::$jci_CommonStateStrings = true;
        self::$instance = (new \org\allbinary\string\CommonStateStrings())->jinit_CommonStateStrings_0();
    }

    public function initFields_CommonStateStrings() {
        $this->CONTEXT = 'Context: ';
        $this->FINISH = 'finish';
        $this->CREATE = 'onCreate';
        $this->START = 'onStart';
        $this->RESTART = 'onRestart';
        $this->RESUME = 'onResume';
        $this->PAUSE = 'onPause';
        $this->STOP = 'onStop';
        $this->DESTROY = 'onDestroy';
        $this->BIND = 'onBind';
        $this->ON_SAVE_INSTANCE_STATE = 'onSaveInstanceState';
        $this->ON_START_COMMAND = 'onStartCommand';
        return $this;
    }

    public function jinit_CommonStateStrings_0() {
        $this->jinit_Object_0();
        $this->initFields_CommonStateStrings();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\string\CommonStateStrings::jclinit();

