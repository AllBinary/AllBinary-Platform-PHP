<?php
// Generated Code Do Not Modify
namespace org\allbinary\string;

class CommonStrings extends \java\lang\Object_ {
    public $EMPTY = null;
    public $CREATE_IMAGE = null;
    public $PLEASE_WAIT = null;
    public $PLEASE_WAIT_FOR_SERVER = null;
    public $PERIODS = null;
    public $LOADING = null;
    public $CONSTRUCTOR = null;
    public $START = null;
    public $END = null;
    public $EXCEPTION = null;
    public $EXCEPTION_LABEL = null;
    public $CLEANUP = null;
    public $INIT = null;
    public $CLOSE = null;
    public $UP = null;
    public $DOWN = null;
    public $LEFT = null;
    public $RIGHT = null;
    public $DIRECTION_NAME = null;
    public $CREATE = null;
    public $REMOVE = null;
    public $UPDATE = null;
    public $DELETE = null;
    public $delete = null;
    public $LOAD = null;
    public $SAVE = null;
    public $ADD = null;
    public $DROP = null;
    public $INSERT = null;
    public $VISIT = null;
    public $START_METHOD_NAME = null;
    public $END_METHOD_NAME = null;
    public $GET = null;
    public $PROCESS = null;
    public $GET_INSTANCE = null;
    public $GET_LIST = null;
    public $RUN = null;
    public $START_RUNNABLE = null;
    public $RUNNING = null;
    public $END_RUNNABLE = null;
    public $DISABLE = null;
    public $ENABLE = null;
    public $SUCCESS = null;
    public $FAILURE = null;
    public $NOT_IMPLEMENTED = null;
    public $UNKNOWN = null;
    public $ON_EVENT = null;
    public $IS_VALID = null;
    public $TOSTRING = null;
    public $ADD_LISTENER = null;
    public $REMOVE_LISTENER = null;
    public $SIZE = null;
    public static $jci_CommonStrings = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_CommonStrings) {
            return;
        }
        self::$jci_CommonStrings = true;
        self::$instance = (new \org\allbinary\string\CommonStrings())->jinit_CommonStrings_0();
    }

    public function initFields_CommonStrings() {
        $this->EMPTY = 'Empty';
        $this->CREATE_IMAGE = 'createImage';
        $this->PLEASE_WAIT = 'Please Wait';
        $this->PLEASE_WAIT_FOR_SERVER = 'Please Wait Getting Data From Server...';
        $this->PERIODS = '...';
        $this->LOADING = 'Loading...';
        $this->CONSTRUCTOR = 'Constructor';
        $this->START = 'Start';
        $this->END = 'End';
        $this->EXCEPTION = 'Exception';
        $this->EXCEPTION_LABEL = 'Exception: ';
        $this->CLEANUP = 'cleanup';
        $this->INIT = 'init';
        $this->CLOSE = 'close';
        $this->UP = 'up';
        $this->DOWN = 'down';
        $this->LEFT = 'left';
        $this->RIGHT = 'right';
        $this->DIRECTION_NAME = \JR::arr([$this->DOWN, $this->LEFT, $this->RIGHT, $this->UP]);
        $this->CREATE = 'Create';
        $this->REMOVE = 'Remove';
        $this->UPDATE = 'Update';
        $this->DELETE = 'Delete';
        $this->delete = 'delete';
        $this->LOAD = 'load';
        $this->SAVE = 'save';
        $this->ADD = 'Add';
        $this->DROP = 'Drop';
        $this->INSERT = 'Insert';
        $this->VISIT = 'visit';
        $this->START_METHOD_NAME = $this->START;
        $this->END_METHOD_NAME = 'end';
        $this->GET = 'get';
        $this->PROCESS = 'process';
        $this->GET_INSTANCE = 'getInstance';
        $this->GET_LIST = 'getList';
        $this->RUN = 'run';
        $this->START_RUNNABLE = 'Start Runnable';
        $this->RUNNING = 'Running';
        $this->END_RUNNABLE = 'End Runnable';
        $this->DISABLE = 'disable';
        $this->ENABLE = 'enable';
        $this->SUCCESS = 'Command Success';
        $this->FAILURE = 'Command Failed';
        $this->NOT_IMPLEMENTED = 'Not Implemented';
        $this->UNKNOWN = 'Unknown';
        $this->ON_EVENT = 'onEvent';
        $this->IS_VALID = 'isValid';
        $this->TOSTRING = 'toString';
        $this->ADD_LISTENER = 'addListener';
        $this->REMOVE_LISTENER = 'removeListener';
        $this->SIZE = 'size';
        return $this;
    }

    public function jinit_CommonStrings_0() {
        $this->jinit_Object_0();
        $this->initFields_CommonStrings();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\string\CommonStrings::jclinit();

