<?php
// Generated Code Do Not Modify
namespace org\allbinary\thread;

class ThreadPool extends \java\lang\Object_ {
    public $logUtil = null;
    public $commonStrings = null;
    public $NULL_RUNNABLE = null;
    public $threadPoolStrings = null;
    public $threadObjectUtil = null;
    public $poolName = null;
    public $priority = 0;
    public $isAlive = false;
    public $taskQueue = null;
    public $threadID = 0;
    public $numThreads = 0;
    public $runningTask = false;
    public static $jci_ThreadPool = false;
    public static $ROOT_NAME = '-PooledThread-';
    public static $NORMAL_PRIORITY = 0;

    public static function jclinit() {
        if (self::$jci_ThreadPool) {
            return;
        }
        self::$jci_ThreadPool = true;
        self::$NORMAL_PRIORITY = \java\lang\Thread::$NORM_PRIORITY;
    }

    public function initFields_ThreadPool() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->NULL_RUNNABLE = \org\allbinary\thread\NullRunnable::getInstance_0();
        $this->threadPoolStrings = \org\allbinary\thread\ThreadPoolStrings::getInstance_0();
        $this->threadObjectUtil = \org\allbinary\thread\ThreadObjectUtil::getInstance_0();
        $this->isAlive = false;
        $this->taskQueue = \org\allbinary\util\BasicArrayListUtil::getInstance_0()->getImmutableInstance_0();
        return $this;
    }
    public function jinit_ThreadPool_3($poolName, $numThreads, $priority) {
        $this->jinit_Object_0();
        $this->initFields_ThreadPool();
        $this->poolName = $poolName;
        $this->priority = $priority;
        $this->numThreads = $numThreads;
        return $this;
    }
    public function init_0() {
        if ((!$this->isAlive)) {
            $this->isAlive = true;
            $this->taskQueue = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
            $pooledThread = null;
            $i = 0;
            for (; ($i < $this->numThreads); $i = \JR::i32($i + 1)) {
                $pooledThread = (new \org\allbinary\thread\PooledThread())->jinit_PooledThread_1($this);
                $pooledThread->setPriority_1($this->priority);
                $pooledThread->start_0();
            }
        }
    }
    public function runAPriorityTask_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function runTaskWithPriority_1($task) {
        {
            if ((!$this->isAlive)) {
                $this->init_0();
            }
            if (($task !== null)) {
                $size = $this->taskQueue->size_0();
                $runnable = null;
                $lowerPriorityRunnable = $this->threadObjectUtil->NULL_PRIORITY_RUNNABLE;
                $index = 0;
                for (; ($index < $size); $index = \JR::i32($index + 1)) {
                    $runnable = $this->taskQueue->get_1($index);
                    if (($runnable->getPriority_0() > $task->getPriority_0())) {
                        $lowerPriorityRunnable = $runnable;
                        break;
                    }
                }
                if ((\JR::same($lowerPriorityRunnable, $this->threadObjectUtil->NULL_PRIORITY_RUNNABLE))) {
                    $this->taskQueue->add_1($task);
                } else {
                    $index = $this->taskQueue->indexOf_1($lowerPriorityRunnable);
                    $this->taskQueue->addAt_2($index, $task);
                }
                $this->notify_0();
            }
        }
    }
    public function runTask_1($task) {
        {
            if ((!$this->isAlive)) {
                $this->init_0();
            }
            if (($task !== null)) {
                $this->taskQueue->add_1($task);
                $this->notify_0();
            }
        }
    }
    public function getTask_0() {
        {
            while (($this->taskQueue->size_0() == 0)) {
                if ((!$this->isAlive)) {
                    return $this->NULL_RUNNABLE;
                }
                $this->wait_0();
            }
            $runnable = $this->taskQueue->removeAt_1(0);
            return $runnable;
        }
    }
    public function clear_0() {
        {
            if ($this->isAlive) {
                $this->taskQueue->clear_0();
            }
        }
    }
    public function close_0() {
        {
            if ($this->isAlive) {
                $this->isAlive = false;
                $this->taskQueue->clear_0();
            }
        }
    }
    public function join_0() {
        {
            $this->isAlive = false;
            $this->taskQueue->clear_0();
            $this->notifyAll_0();
        }
    }
    public function isBusy_0() {
        if ((!$this->isAlive)) {
            return false;
        }
        if (($this->taskQueue->size_0() > 0)) {
            return true;
        }
        if ($this->runningTask) {
            return true;
        }
        return false;
    }
    public function threadStarted_0() {
    }
    public function threadStopped_0() {
        if (($this->numThreads == 1)) {
            $this->isAlive = false;
            $this->taskQueue->clear_0();
        }
    }
    public function startTask_1($task) {
    }
    public function completedTask_1($task) {
    }
    public function createName_0() {
        return (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($this->poolName)->append_1(self::$ROOT_NAME)->appendint_1(\JR::postInc($this->threadID, +1, 'INT'))->toString_0();
    }
}

\org\allbinary\thread\ThreadPool::jclinit();

