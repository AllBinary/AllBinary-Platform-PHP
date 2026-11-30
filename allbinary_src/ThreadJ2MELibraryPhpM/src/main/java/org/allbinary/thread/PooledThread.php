<?php
// Generated Code Do Not Modify
namespace org\allbinary\thread;

class PooledThread extends \java\lang\Thread {
    public $logUtil = null;
    public $commonStrings = null;
    public $threadObjectUtil = null;
    public $threadPool = null;
    public $INTERRUPT_EXCEPTION = null;
    public static $jci_PooledThread = false;

    public static function jclinit() {
        if (self::$jci_PooledThread) {
            return;
        }
        self::$jci_PooledThread = true;
    }

    public function initFields_PooledThread() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->threadObjectUtil = \org\allbinary\thread\ThreadObjectUtil::getInstance_0();
        $this->INTERRUPT_EXCEPTION = 'Exit InterruptedException';
        return $this;
    }
    public function jinit_PooledThread_1($threadPool) {
        $this->jinit_Thread_1($threadPool->createName_0());
        $this->initFields_PooledThread();
        $this->logUtil->putF_3($this->commonStrings->CONSTRUCTOR, $this, $this->commonStrings->CONSTRUCTOR);
        $this->threadPool = $threadPool;
        return $this;
    }
    public function run_0() {
        $this->threadPool->threadStarted_0();
        while (true) {
            $task2 = $this->threadObjectUtil->NULL_PRIORITY_RUNNABLE;
            try {
                $task2 = $this->threadPool->getTask_0();
                $this->threadPool->runningTask = true;
                $this->threadPool->startTask_1($task2);
            } catch (\Throwable $jxN70016) {
                $jcN70016 = \JR::caught($jxN70016);
                if (($jcN70016 instanceof \java\lang\InterruptedException)) {
                    $ex = $jcN70016;
                $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
                $logUtil->putF_3($this->INTERRUPT_EXCEPTION, $this, $this->commonStrings->RUN);
                break;
                } else {
                    throw $jxN70016;
                }
            }
            if ((\JR::same($task2, $this->threadObjectUtil->NULL_PRIORITY_RUNNABLE))) {
                break;
            }
            try {
                $task2->run_0();
                $this->threadPool->completedTask_1($task2);
                $this->threadPool->runningTask = false;
            } catch (\Throwable $jxN70319) {
                $jcN70319 = \JR::caught($jxN70319);
                if (($jcN70319 instanceof \java\lang\Exception)) {
                    $e = $jcN70319;
                $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
                $logUtil->put_4((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($this->commonStrings->EXCEPTION_LABEL)->append_1(\org\allbinary\logic\string\StringUtil::getInstance_0()->toString_1($task2))->toString_0(), $this, $this->commonStrings->RUN, $e);
                } else {
                    throw $jxN70319;
                }
            }
        }
        $this->threadPool->threadStopped_0();
    }
}

\org\allbinary\thread\PooledThread::jclinit();

