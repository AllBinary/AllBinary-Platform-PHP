<?php
// Generated Code Do Not Modify
namespace org\allbinary\thread;

class SecondaryThreadPool extends \org\allbinary\thread\ThreadPool {
    public static $jci_SecondaryThreadPool = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_SecondaryThreadPool) {
            return;
        }
        self::$jci_SecondaryThreadPool = true;
        self::$instance = (new \org\allbinary\thread\SecondaryThreadPool())->jinit_SecondaryThreadPool_3('Secondary', 1, \org\allbinary\thread\ThreadPool::$NORMAL_PRIORITY);
    }

    public function initFields_SecondaryThreadPool() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_SecondaryThreadPool_3($poolName, $numThreads, $priority) {
        $this->jinit_ThreadPool_3($poolName, $numThreads, $priority);
        $this->initFields_SecondaryThreadPool();
        return $this;
    }
    public function runTask_1($task) {
        $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1(\org\allbinary\logic\string\StringUtil::getInstance_0()->toString_1($task))->appendlong_1(\java\lang\System::currentTimeMillis_0())->toString_0(), $this, $this->threadPoolStrings->ADD_TASK);
        parent::runTask_1($task);
    }
    public function startTask_1($task) {
        $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($this->threadPoolStrings->START_TASK)->append_1(\org\allbinary\logic\string\StringUtil::getInstance_0()->toString_1($task))->appendlong_1(\java\lang\System::currentTimeMillis_0())->toString_0(), $this, $this->commonStrings->RUN);
    }
    public function completedTask_1($task) {
        $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($this->threadPoolStrings->COMPLETE_TASK)->append_1(\org\allbinary\logic\string\StringUtil::getInstance_0()->toString_1($task))->appendlong_1(\java\lang\System::currentTimeMillis_0())->toString_0(), $this, $this->commonStrings->RUN);
    }
}

\org\allbinary\thread\SecondaryThreadPool::jclinit();

