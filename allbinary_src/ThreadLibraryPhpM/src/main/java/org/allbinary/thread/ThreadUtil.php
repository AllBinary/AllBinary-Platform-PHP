<?php
// Generated Code Do Not Modify
namespace org\allbinary\thread;

class ThreadUtil extends \java\lang\Object_ {
    public $logUtil = null;
    public $JOIN = null;
    public static $jci_ThreadUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ThreadUtil) {
            return;
        }
        self::$jci_ThreadUtil = true;
        self::$instance = (new \org\allbinary\thread\ThreadUtil())->jinit_ThreadUtil_0();
    }

    public function initFields_ThreadUtil() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->JOIN = 'join';
        return $this;
    }

    public function jinit_ThreadUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_ThreadUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function isRunning_1($thread) {
        if ((($thread !== null) && $thread->isAlive_0())) {
            return true;
        } else {
            return false;
        }
    }
    public function join_1($thread) {
        if (\org\allbinary\thread\ThreadUtil::getInstance_0()->isRunning_1($thread)) {
            $this->logUtil->putF_3('Waiting for Thread To Join/End', $this, $this->JOIN);
            $thread->join_0();
        }
    }
}

\org\allbinary\thread\ThreadUtil::jclinit();

