<?php
// Generated Code Do Not Modify
namespace org\allbinary\thread;

class ThreadObjectUtil extends \java\lang\Object_ {
    public $NULL_PRIORITY_RUNNABLE = null;
    public static $jci_ThreadObjectUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ThreadObjectUtil) {
            return;
        }
        self::$jci_ThreadObjectUtil = true;
        self::$instance = (new \org\allbinary\thread\ThreadObjectUtil())->jinit_ThreadObjectUtil_0();
    }

    public function initFields_ThreadObjectUtil() {
        $this->NULL_PRIORITY_RUNNABLE = (new \org\allbinary\thread\NullPriorityRunnable())->jinit_NullPriorityRunnable_0();
        return $this;
    }

    public function jinit_ThreadObjectUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_ThreadObjectUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function notifyObject_1($anyType) {
        $anyType->notify_0();
    }
    public function waitObject_1($anyType) {
        $anyType->wait_0();
    }
    public function waitObjectFor_2($anyType, $delay) {
        \org\allbinary\TsUtil::getInstance_0()->waitFor_2($anyType, $delay);
    }
    public function processThread_1($runnable) {
        $thread = (new \java\lang\Thread())->jinit_Thread_1($runnable);
        $thread->start_0();
    }
}

\org\allbinary\thread\ThreadObjectUtil::jclinit();

