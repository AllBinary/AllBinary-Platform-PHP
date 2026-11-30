<?php
// Generated Code Do Not Modify
namespace org\allbinary\thread;

class ThreadFactoryUtil extends \java\lang\Object_ {
    public $logUtil = null;
    public static $jci_ThreadFactoryUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ThreadFactoryUtil) {
            return;
        }
        self::$jci_ThreadFactoryUtil = true;
        self::$instance = (new \org\allbinary\thread\ThreadFactoryUtil())->jinit_ThreadFactoryUtil_0();
    }

    public function initFields_ThreadFactoryUtil() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }

    public function jinit_ThreadFactoryUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_ThreadFactoryUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function getInstanceGameCanvasRunnable_1($runnable) {
        return $this->getInstanceType_2($runnable, $runnable->getType_0());
    }
    public function getInstanceForRunnable_1($runnable) {
        return $this->getInstanceType_2($runnable, $runnable->getType_0());
    }
    public function getInstanceType_2($runnable, $type) {
        $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        if (\org\allbinary\J2MEUtil::isHTML_0()) {
            if ((($type == \org\allbinary\game\displayable\canvas\DemoCanvas::$TYPE) || ($type == \org\allbinary\game\displayable\canvas\AllBinaryGameCanvas::$TYPE))) {
                $demoGameSingleThreadStartRunnable = (new \org\allbinary\game\displayable\canvas\RunnableCanvasSingleThreadStartRunnable())->jinit_RunnableCanvasSingleThreadStartRunnable_1($runnable);
                \org\allbinary\logic\communication\log\PreLogUtil::put_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('Using Pseudo Thread for DemoCanvas/AllBinaryGameCanvas under PlayN/HTML5: ')->append_1(\org\allbinary\logic\string\StringUtil::getInstance_0()->toString_1($runnable))->toString_0(), $this, $commonStrings->CONSTRUCTOR);
                $primaryThreadPool = \org\allbinary\thread\PrimaryThreadPool::getInstance_0();
                $primaryThreadPool->runTask_1($demoGameSingleThreadStartRunnable);
            } else {
                \org\allbinary\logic\communication\log\PreLogUtil::put_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('Using Pseudo Thread for Runnable under PlayN/HTML5: ')->append_1(\org\allbinary\logic\string\StringUtil::getInstance_0()->toString_1($runnable))->toString_0(), $this, $commonStrings->CONSTRUCTOR);
                $primaryThreadPool = \org\allbinary\thread\PrimaryThreadPool::getInstance_0();
                $primaryThreadPool->runTask_1($runnable);
            }
        }
        $thread = (new \java\lang\Thread())->jinit_Thread_2($runnable, $runnable->toString_0());
        $this->logUtil->putF_3($thread->toString_0(), $this, $commonStrings->CONSTRUCTOR);
        return $thread;
    }
    public function start_1($thread) {
        $thread->start_0();
    }
}

\org\allbinary\thread\ThreadFactoryUtil::jclinit();

