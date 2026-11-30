<?php
// Generated Code Do Not Modify
namespace org\allbinary\canvas;

class RunnableCanvas extends \org\allbinary\graphics\displayable\MyCanvas implements \org\allbinary\thread\RunnableInterface {
    public $nullUtil = null;
    public $stdUtil = null;
    public $systemWrapper = null;
    public $tsUtil = null;
    public $thread = null;
    public $currentThread = null;
    public $running = false;
    public $loopTimeHelper = null;
    public $runnableCanvasRefreshHelper = null;
    public $commonLabels = null;
    public $threadObjectUtil = null;
    public $SET_RUNNING = null;
    public $IS_RUNNING = null;
    public $THREAD = null;
    public $NOT_EQUAL = null;
    public $PAUSE_SLEEP = null;
    public $START_PAUSE = null;
    public $END_PAUSE = null;
    public $PROCESS_LOOP_SLEEP = null;
    public $pauseWait = 0;
    public $notified = false;
    public static $jci_RunnableCanvas = false;

    public static function jclinit() {
        if (self::$jci_RunnableCanvas) {
            return;
        }
        self::$jci_RunnableCanvas = true;
    }

    public function initFields_RunnableCanvas() {
        $this->nullUtil = \org\allbinary\logic\NullUtil::getInstance_0();
        $this->stdUtil = \org\allbinary\logic\StdUtil::getInstance_0();
        $this->systemWrapper = \org\allbinary\logic\ABSystemWrapper::getInstance_0();
        $this->tsUtil = \org\allbinary\TsUtil::getInstance_0();
        $this->thread = \org\allbinary\thread\NullThread::$NULL_THREAD;
        $this->currentThread = \org\allbinary\thread\NullThread::$NULL_THREAD;
        $this->loopTimeHelper = (new \org\allbinary\time\TimeDelayHelper())->jinit_TimeDelayHelper_1(\org\allbinary\game\displayable\canvas\NullWaitGameRunnable::getInstance_0()->WAIT);
        $this->runnableCanvasRefreshHelper = \org\allbinary\canvas\Processor::getInstance_0();
        $this->commonLabels = \org\allbinary\string\CommonLabels::getInstance_0();
        $this->threadObjectUtil = \org\allbinary\thread\ThreadObjectUtil::getInstance_0();
        $this->SET_RUNNING = 'setRunning';
        $this->IS_RUNNING = 'isRunning';
        $this->THREAD = 'Thread: ';
        $this->NOT_EQUAL = ' != ';
        $this->PAUSE_SLEEP = 'pause sleep';
        $this->START_PAUSE = 'start pause - game thread sleep at: ';
        $this->END_PAUSE = 'end pause - game thread sleep at: ';
        $this->PROCESS_LOOP_SLEEP = 'processLoopSleep';
        $this->pauseWait = 0;
        $this->notified = false;
        return $this;
    }
    public function jinit_RunnableCanvas_3($commandListener, $childNameList, $hasParam) {
        $this->jinit_MyCanvas_2(\org\allbinary\string\CommonStrings::getInstance_0()->UNKNOWN, $childNameList);
        $this->initFields_RunnableCanvas();
        $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('RunnableCanvas delay: ')->appendint_1($this->loopTimeHelper->delay)->toString_0(), $this, $this->commonStrings->CONSTRUCTOR);
        $this->runnableCanvasRefreshHelper = (new \org\allbinary\canvas\RunnableCanvasRefreshHelper())->jinit_RunnableCanvasRefreshHelper_1($this);
        if (($commandListener !== null)) {
            $this->initCommands_1($commandListener);
        } else if ($hasParam) {
            $this->logUtil->putF_3('commandListener was null', $this, 'initCommands');
        }
        return $this;
    }
    public function initCommands_1($cmdListener) {
        $this->logUtil->putF_3($this->commonStrings->NOT_IMPLEMENTED, $this, 'initCommands');
    }
    public function isMainCanvas_0() {
        if (($this->getCustomCommandListener_0() !== null)) {
            return true;
        } else {
            return false;
        }
    }
    public function setThread_1($thread) {
        $this->thread = $thread;
    }
    public function setRunning_1($running) {
        $this->running = $running;
        if ((!$this->running)) {
            $this->thread = \org\allbinary\thread\NullThread::$NULL_THREAD;
            {
                $this->threadObjectUtil->notifyObject_1($this);
            }
        }
        $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($this->IS_RUNNING)->appendboolean_1($this->running)->toString_0(), $this, $this->SET_RUNNING);
    }
    public function isRunning_0() {
        if (($this->thread === $this->currentThread)) {
            return $this->running;
        } else {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $stringBuffer->append_1($this->THREAD);
            if (($this->thread !== null)) {
                $stringBuffer->append_1($this->thread->toString_0());
            }
            $stringBuffer->append_1($this->NOT_EQUAL);
            if (($this->currentThread !== null)) {
                $stringBuffer->append_1(\org\allbinary\logic\string\StringUtil::getInstance_0()->toString_1($this->currentThread));
            }
            $this->logUtil->putF_3($stringBuffer->toString_0(), $this, $this->IS_RUNNING);
            return false;
        }
    }
    public function getLoopTimeHelperP_0() {
        return $this->loopTimeHelper;
    }
    public function setWait_1($wait) {
        $this->loopTimeHelper->delay = $wait;
        $this->pauseWait = \JR::lmul($wait, 3);
        $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('setWait - delay: ')->appendint_1($this->loopTimeHelper->delay)->toString_0(), $this, $this->commonStrings->CONSTRUCTOR);
    }
    public function getWait_0() {
        return $this->loopTimeHelper->delay;
    }
    public function setCurrentThread_0() {
        $this->currentThread = \java\lang\Thread::currentThread_0();
    }
    public function setCurrentThreadFake_0() {
        $this->currentThread = $this->thread;
    }
    public function showNotify_0() {
        try {
            $this->stopWaiting_0();
        } catch (\Throwable $jxN80313) {
            $jcN80313 = \JR::caught($jxN80313);
            if (($jcN80313 instanceof \java\lang\Exception)) {
                $e = $jcN80313;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'showNotify', $e);
            } else {
                throw $jxN80313;
            }
        }
    }
    public function stopWaiting_0() {
        $this->notified = true;
        {
            $this->threadObjectUtil->notifyObject_1($this);
        }
        $this->repaint_0();
    }
    public function waitOnNotify_1_long($wait) {
        if ((!$this->notified)) {
            if (($wait > 0)) {
                $this->threadObjectUtil->waitObjectFor_2($this, $wait);
            } else {
                $this->threadObjectUtil->waitObject_1($this);
            }
        }
    }
    public function processSleep_0() {
        \java\lang\Thread::sleep_1($this->pauseWait);
    }
    public function isPausable_0() {
        return false;
    }
    public function processGameSleep_1($sleep) {
        \java\lang\Thread::sleep_1($sleep);
    }
    public function processLoopSleep_0() {
        $this->runnableCanvasRefreshHelper->process_0();
        if ($this->isPaused_0()) {
            $stringMaker = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            if (($this->isRunning_0() && (!$this->isSingleThread_0()))) {
                $stringMaker->delete_2(0, $stringMaker->length_0());
                $currentTimeMillis = $this->systemWrapper->currentTimeMillis_0();
                $this->logUtil->putF_3($stringMaker->append_1($this->START_PAUSE)->appendlong_1($currentTimeMillis)->append_1($this->PAUSE_SLEEP)->appendlong_1($this->pauseWait)->toString_0(), $this, $this->PROCESS_LOOP_SLEEP);
                while ((($this->isPaused_0() && $this->isRunning_0()) && (!$this->isSingleThread_0()))) {
                    $this->processSleep_0();
                    if ((!$this->isPausable_0())) {
                        $stringMaker->delete_2(0, $stringMaker->length_0());
                        $this->logUtil->putF_3($stringMaker->append_1($this->END_PAUSE)->appendlong_1($currentTimeMillis)->toString_0(), $this, $this->PROCESS_LOOP_SLEEP);
                        return;
                    }
                }
            }
        }
        $elapsedTime = $this->loopTimeHelper->getElapsedTNT_0();
        $wait = $this->loopTimeHelper->delay;
        if (($elapsedTime > $wait)) {
            $elapsedTime = $wait;
        } else {
            $this->processGameSleep_1(\JR::lsub($wait, $elapsedTime));
        }
    }
    public function isSingleThread_0() {
        return false;
    }
    public function run_0() {
        $this->setCurrentThread_0();
    }
    public function end2_0() {
    }
    public function getType_0() {
        return -1;
    }
    public function waitOnNotify_1_int($a1) {
        return parent::waitOnNotify_1($a1);
    }
    public function waitOnNotify_1($a1) {
        if (\JR::isInt($a1)) {
            return $this->waitOnNotify_1_long($a1);
        }
        if (\JR::isInt($a1)) {
            return $this->waitOnNotify_1_int($a1);
        }
        return $this->waitOnNotify_1_long($a1);
    }
}

\org\allbinary\canvas\RunnableCanvas::jclinit();

