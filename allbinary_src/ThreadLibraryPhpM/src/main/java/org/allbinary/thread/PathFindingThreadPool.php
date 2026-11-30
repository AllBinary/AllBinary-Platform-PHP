<?php
// Generated Code Do Not Modify
namespace org\allbinary\thread;

class PathFindingThreadPool extends \org\allbinary\thread\ThreadPool {
    public static $jci_PathFindingThreadPool = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_PathFindingThreadPool) {
            return;
        }
        self::$jci_PathFindingThreadPool = true;
        self::$instance = (new \org\allbinary\thread\PathFindingThreadPool())->jinit_PathFindingThreadPool_3('PathFinding', 1, 1);
    }

    public function initFields_PathFindingThreadPool() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_PathFindingThreadPool_3($poolName, $numThreads, $priority) {
        $this->jinit_ThreadPool_3($poolName, $numThreads, \org\allbinary\thread\ThreadPool::$NORMAL_PRIORITY);
        $this->initFields_PathFindingThreadPool();
        return $this;
    }
    public function runTaskWithPriority_1($task) {
        parent::runTaskWithPriority_1($task);
    }
    public function runTask_1($task) {
        parent::runTask_1($task);
    }
    public function startTask_1($task) {
    }
    public function completedTask_1($task) {
    }
}

\org\allbinary\thread\PathFindingThreadPool::jclinit();

