<?php
// Generated Code Do Not Modify
namespace org\allbinary\thread;

class NullThread extends \java\lang\Object_ {
    public static $jci_NullThread = false;
    public static $NULL_THREAD = null;

    public static function jclinit() {
        if (self::$jci_NullThread) {
            return;
        }
        self::$jci_NullThread = true;
        self::$NULL_THREAD = (new \java\lang\Thread())->jinit_Thread_2(\org\allbinary\thread\NullRunnable::getInstance_0(), \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
    }

    public function initFields_NullThread() {
        return $this;
    }

    public function jinit_NullThread_0() {
        $this->jinit_Object_0();
        $this->initFields_NullThread();
        return $this;
    }
}

\org\allbinary\thread\NullThread::jclinit();

