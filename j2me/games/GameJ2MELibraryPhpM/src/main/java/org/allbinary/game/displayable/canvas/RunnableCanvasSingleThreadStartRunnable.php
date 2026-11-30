<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\displayable\canvas;

class RunnableCanvasSingleThreadStartRunnable extends \org\allbinary\game\displayable\canvas\GameRunnable {
    public $logUtil = null;
    public $runnableCanvas = null;
    public static $jci_RunnableCanvasSingleThreadStartRunnable = false;

    public static function jclinit() {
        if (self::$jci_RunnableCanvasSingleThreadStartRunnable) {
            return;
        }
        self::$jci_RunnableCanvasSingleThreadStartRunnable = true;
    }

    public function initFields_RunnableCanvasSingleThreadStartRunnable() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_RunnableCanvasSingleThreadStartRunnable_1($demoCanvas) {
        $this->jinit_GameRunnable_0();
        $this->initFields_RunnableCanvasSingleThreadStartRunnable();
        $this->runnableCanvas = $demoCanvas;
        return $this;
    }
    public function run_0() {
        try {
            $this->runnableCanvas->run_0();
        } catch (\Throwable $jxN76033) {
            $jcN76033 = \JR::caught($jxN76033);
            if (($jcN76033 instanceof \java\lang\Exception)) {
                $e = $jcN76033;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $this->logUtil->put_4($commonStrings->EXCEPTION, $this, $commonStrings->RUN, $e);
            } else {
                throw $jxN76033;
            }
        }
    }
    public function processLoopSleep_0() {
        $this->runnableCanvas->processLoopSleep_0();
    }
}

\org\allbinary\game\displayable\canvas\RunnableCanvasSingleThreadStartRunnable::jclinit();

