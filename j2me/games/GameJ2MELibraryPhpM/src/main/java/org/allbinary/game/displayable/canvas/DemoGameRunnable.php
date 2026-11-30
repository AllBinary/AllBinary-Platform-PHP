<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\displayable\canvas;

class DemoGameRunnable extends \org\allbinary\game\displayable\canvas\GameRunnable {
    public $logUtil = null;
    public $demoCanvas = null;
    public $gameTickTimeDelayHelper = null;
    public static $jci_DemoGameRunnable = false;

    public static function jclinit() {
        if (self::$jci_DemoGameRunnable) {
            return;
        }
        self::$jci_DemoGameRunnable = true;
    }

    public function initFields_DemoGameRunnable() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->gameTickTimeDelayHelper = \org\allbinary\time\GameTickTimeDelayHelperFactory::getInstance_0();
        return $this;
    }
    public function jinit_DemoGameRunnable_1($demoCanvas) {
        $this->jinit_GameRunnable_0();
        $this->initFields_DemoGameRunnable();
        $this->demoCanvas = $demoCanvas;
        return $this;
    }
    public function run_0() {
        try {
            $this->demoCanvas->getLoopTimeHelperP_0()->setStartTime_1($this->gameTickTimeDelayHelper->setStartTime_0());
            $this->demoCanvas->processGame_0();
        } catch (\Throwable $jxN82122) {
            $jcN82122 = \JR::caught($jxN82122);
            if (($jcN82122 instanceof \java\lang\Exception)) {
                $e = $jcN82122;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $this->logUtil->put_4($commonStrings->EXCEPTION, $this, $commonStrings->RUN, $e);
            } else {
                throw $jxN82122;
            }
        }
    }
    public function processLoopSleep_0() {
        $this->demoCanvas->processLoopSleep_0();
    }
}

\org\allbinary\game\displayable\canvas\DemoGameRunnable::jclinit();

